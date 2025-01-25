<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\InvoiceMail;
use App\Models\Package;
use App\Models\Payment;
use App\Models\PurchaseImage;
use App\Models\PurchasePackage;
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
                    'description' => 'Pago hecho por '.auth()->user()->fullname,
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

            $cart->each(function ($cart) use ($payment) {
                $this->createPurchaseImage($cart, $payment);
            });

            try {
                Mail::to(Auth::user())->send(new InvoiceMail($payment));
            } catch (\Exception $e) {
            }

            Cart::destroy();
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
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
}
