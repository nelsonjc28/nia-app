<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\InvoiceMail;
use App\Models\Package;
use App\Models\Payment;
use App\Models\PurchaseImage;
use App\Models\PurchasePackage;
use App\Models\AvailablePhotoCounter;
use App\Models\User;
use Carbon\Carbon;
use Dompdf\FrameDecorator\Page;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Stripe\Payout;

class PaymentController extends Controller
{

    function totalImage()
    {
        $payments_id = Payment::where('user_id', Auth::user()->id)->pluck('id');
        $purchaseImageCount = PurchaseImage::whereIn('payment_id', $payments_id)->count();
        return $purchaseImageCount;
    }

    public function store(Request $request)
    {

        $request->validate([
            'amount' => 'required',
            'stripeToken' => 'required|string',
        ]);

        $cart = Cart::content();

        $charge = '';
        try {
            $stripe_id = null;

            $payment = $this->createPayment($stripe_id, $request);

            $cart->each(function ($cart) use ($payment) {
                $avPhCounter = AvailablePhotoCounter::where('user_id', Auth::user()->id)
                    ->where('is_active', 1)->first();

                if (!$avPhCounter) {
                    throw new \Exception('No posee un paquete de fotos activo');
                }

                $package = Package::where('id', $avPhCounter->package_id)->first();
                if ($package->to != $avPhCounter->numb_img) {

                    $this->createPurchaseImage($cart, $payment);
                    $avPhCounter->numb_img = $avPhCounter->numb_img + 1;

                    if ($avPhCounter->numb_img == $package->to) {
                        $avPhCounter->is_active = 0;
                    }

                    $avPhCounter->save();
                } else {
                    $avPhCounter->is_active = 0;
                    $avPhCounter->save();
                }
            });

            Cart::destroy();
        } catch (\Exception $e) {
            $errorMessage = $this->translateStripeError($e->getMessage());
            return back()->withErrors(['error' => $errorMessage]);
        }


        return  redirect()->route('my_image')->with('success', 'Compra realizada con exito');
    }

    function createPayment($stripe_payment_id, Request $request)
    {
        return Payment::create([
            'stripe_id' => $stripe_payment_id,
            'user_id' => Auth::user()->id,
            'payment_date' => Carbon::now()->format('Y-m-d'),
            'amount' => $request->amount,
        ]);
    }

    function createPurchaseImage($cartContent, $payment)
    {
        if ($cartContent->name == 'imagen') {
            $payment = PurchaseImage::create([
                'group_image_id' => $cartContent->id,
                'payment_id' => $payment->id,
            ]);
        } else {
            $payment = PurchasePackage::create([
                'package_id' => $cartContent->id,
                'payment_id' => $payment->id,
            ]);
        }
    }


    public function getStripeClient($StripeClientId)
    {
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
        return $stripe->customers->retrieve($StripeClientId);
    }

    public function createStripeClient($fullname)
    {
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
        return $stripe->customers->create([
            'name' => $fullname,
        ]);
    }

    public function updateStripeClientId($client)
    {
        auth()->user()->update([
            'stripe_client_id' => $client->id
        ]);
    }

    public function deleteSource($client, $request)
    {
        return \Stripe\Customer::deleteSource(
            $client->id,
            $request->stripeToken,
        );
    }

    public function storePackage(Request $request)
    {

        $request->validate([
            'amount' => 'required',
            'stripeToken' => 'required|string',
        ], [
            'amount.required' => 'Debes seleccionar un paquete',
        ]);

        $package = Package::where('id', $request->package_id)->first();
        $hasPackage = AvailablePhotoCounter::where('package_id', $request->package_id)
            ->where('user_id',  Auth::user()->id)->where('is_active', 1)->first();

        if ($hasPackage != null) {
            return back()->withErrors(['error' => 'Aun posee un paquete activo']);
        } else {

            if (
                $package->price == 0 && AvailablePhotoCounter::where('package_id', $request->package_id)
                ->where('user_id',  Auth::user()->id)->count() == 1
            ) {
                return back()->withErrors(['error' => 'El paquete de precio 0 solo esta disponible un vez']);
            }


            if ($request->amount !=  0) {

                if (auth()->user()->stripe_client_id) {
                    $client = $this->getStripeClient(auth()->user()->stripe_client_id);
                } else {
                    $client = $this->createStripeClient(auth()->user()->fullname);
                    $this->updateStripeClientId($client);
                }
            }
            $charge = '';
            try {
                $stripe_id = null;

                if ($request->amount !=  0) {
                    \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
                    $paymentMethod = \Stripe\PaymentMethod::create([
                        'type' => 'card',
                        'card' => ['token' => $request->stripeToken],
                    ]);

                    \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
                    $stripePay = \Stripe\PaymentIntent::create([
                        'amount' => $request->amount * 100,
                        'currency' => 'mxn',
                        'description' => 'Pago hecho por ' . auth()->user()->fullname,
                        'customer' => $client->id,
                        'automatic_payment_methods' => [
                            'enabled' => true,
                            'allow_redirects' => 'never'
                        ],
                        'payment_method' => $paymentMethod->id,
                        'confirm' => true,
                    ]);
                    $stripe_id = $stripePay->id;
                }
                $payment = $this->createPayment($stripe_id, $request);

                $this->storeAvailablePhotoCounter($request);
                try {
                    Mail::to(Auth::user())->send(new InvoiceMail($payment));
                } catch (\Exception $e) {
                }
            } catch (\Exception $e) {
                $errorMessage = $this->translateStripeError($e->getMessage());
                return back()->withErrors(['error' => $errorMessage]);
            }
        }

        return  redirect()->route('my_image')->with('success', 'Compra realizada con exito');
    }

    function storeAvailablePhotoCounter(Request $request)
    {
        $from = Carbon::now()->format('Y') - 1;
        $to = Carbon::now()->format('Y');

        if (Carbon::now() > $to . '-07-15') {
            $from = Carbon::now()->format('Y');
            $to = Carbon::now()->format('Y') +  1;
        }

        AvailablePhotoCounter::create([
            'user_id' => Auth::user()->id,
            'package_id' => $request->package_id,
            'numb_img' => 0,
            'date_from' => $from . '-08-26',
            'date_to' => $to . '-07-15',
            'is_active' => 1,
        ]);
    }


    public function asignedPackge()
    {

        User::where('role_id', 3)->each(function (User $user) {

            $package = Package::where('id', 1)->first();
            $hasPackage = AvailablePhotoCounter::where('package_id', 1)
                ->where('user_id',  $user->id)->first();

            if ($hasPackage == null) {

                $from = Carbon::now()->format('Y') - 1;
                $to = Carbon::now()->format('Y');

                AvailablePhotoCounter::create([
                    'user_id' => $user->id,
                    'package_id' => 1,
                    'numb_img' => 0,
                    'date_from' => $from . '-08-26',
                    'date_to' => $to . '-07-15',
                    'is_active' => 1,
                ]);
            }
        });
    }

    /**
     * Traduce los errores de Stripe al español
     */
    private function translateStripeError($errorMessage)
    {
        $stripeErrors = config('stripe.errors', []);

        // Buscar el código de error específico de Stripe
        foreach ($stripeErrors as $errorCode => $translation) {
            if (strpos($errorMessage, $errorCode) !== false) {
                return $translation;
            }
        }

        // Si no encuentra un error específico, devolver el mensaje original
        return $errorMessage;
    }

    /**
     * Verifica cada 1 de septiembre y asigna el paquete con ID 1 a todos los usuarios
     * que tengan paquetes diferentes al paquete 1, pero solo si el paquete 1 no está activo
     */
    public function checkAndAssignPackages()
    {
        // Verificar si es 1 de septiembre
        $today = Carbon::now();
        if ($today->format('m-d') !== '09-01') {
            return response()->json([
                'message' => 'Este método solo debe ejecutarse el 1 de septiembre',
                'current_date' => $today->format('Y-m-d')
            ]);
        }

        $assignedCount = 0;
        $skippedCount = 0;

        // Obtener todos los usuarios con role_id = 3 (estudiantes)
        User::where('role_id', 3)->each(function (User $user) use (&$assignedCount, &$skippedCount) {
            
            // Verificar si el usuario tiene paquetes diferentes al paquete 1
            $hasOtherPackages = AvailablePhotoCounter::where('user_id', $user->id)
                ->where('package_id', '!=', 1)
                ->exists();

            if (!$hasOtherPackages) {
                $skippedCount++;
                return; // Saltar este usuario si no tiene paquetes diferentes al 1
            }

            // Verificar si el usuario ya tiene el paquete 1 activo
            $hasActivePackage1 = AvailablePhotoCounter::where('user_id', $user->id)
                ->where('package_id', 1)
                ->where('is_active', 1)
                ->first();

            if ($hasActivePackage1) {
                $skippedCount++;
                return; // Saltar este usuario si ya tiene el paquete 1 activo
            }

            // Calcular las fechas para el nuevo paquete
            $currentYear = Carbon::now()->format('Y');
            $from = $currentYear . '-08-26';
            $to = ($currentYear + 1) . '-07-15';

            // Crear el nuevo paquete de fotos con ID 1
            AvailablePhotoCounter::create([
                'user_id' => $user->id,
                'package_id' => 1, // Paquete con ID 1
                'numb_img' => 0,
                'date_from' => $from,
                'date_to' => $to,
                'is_active' => 1,
            ]);

            $assignedCount++;
        });

        return response()->json([
            'message' => 'Verificación de paquetes completada',
            'assigned_packages' => $assignedCount,
            'skipped_users' => $skippedCount,
            'total_processed' => $assignedCount + $skippedCount,
            'date' => $today->format('Y-m-d')
        ]);
    }
}
