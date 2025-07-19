<?php

namespace App\Http\Controllers\Student;

use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\AvailablePhotoCounter;
use App\Models\Category;
use App\Models\GroupImage;
use App\Models\Package;
use App\Models\Payment;
use App\Models\PurchaseImage;
use Carbon\Carbon;
use FontLib\Table\Type\name;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ShoppingcartController extends Controller
{

    public function totalCart()
    {
        $cartCount = Cart::count();
        if ($cartCount > 0) {
            return Cart::count() /* + $this->totalImage() */;
        }
        return 0;
    }

    function totalImage()
    {
        $payments_id = Payment::where('user_id', Auth::user()->id)->pluck('id');
        $purchaseImageCount = PurchaseImage::whereIn('payment_id', $payments_id)->count();
        return $purchaseImageCount;
    }

    public function index()
    {
        $categories = Category::select(['id', 'icon', 'name'])->get();

        $cart = Cart::content();

        $total = 0;
        $totalItems = 0;
        $cartCount = Cart::count();
        if ($cartCount > 0) {
            $totalItems = Cart::count();
        }
        /* if (Auth()->user()->can_download == 0 || Auth()->user()->can_download == null) {
            $amount = Package::where('from', '<=', $totalItems)
                ->where('to', '>=', $totalItems)->first();

            if ($amount != null) {
                $total = $amount->price;
            }
        } else {
            $total = 0;
        } */

        return view('student.photo.index', compact('categories', 'cart', 'total', 'totalItems'));
    }

    public function packages()
    {
        $categories = Category::select(['id', 'icon', 'name'])->get();

        $packages = Package::get();



        return view('student.photo.packages', compact('categories', 'packages'/* , 'total', 'totalItems' */));
    }

    public function store(Request $request)
    {

        if (count($this->itsInTheCart($request->id, $request->title)) != 1) {

            if (Auth()->user()->can_download == 0 || Auth()->user()->can_download == null) {
                //el + 1 es para no meter un item de mas al carrito
                //$totalItems = Cart::count();

                /*  if ($totalItems == 0) {
                    $totalItems = 1;
                } */

                /* $amount = Package::where('from', '<=', $totalItems)
                    ->where('to', '>=', $totalItems)->first(); */


                //if ($amount != null) {
                $groupImage = GroupImage::find($request->id);
                $avPhCounter = AvailablePhotoCounter::where('user_id', Auth::user()->id)->where('is_active', 1)->first();

                if ($avPhCounter != null) {

                    $package = Package::where('id', $avPhCounter->package_id)->first();

                    if (($package->to - $avPhCounter->numb_img) > $this->totalCart()) {

                        $this->addItem($groupImage, $request->title);
                    } else {
                        return response()->json(
                            [
                                'errors' => ["El carrito esta lleno"],
                            ],
                            422
                        );
                    }
                } else {
                    return response()->json(
                        [
                            'errors' => ["Debes comprar un paquete"],
                        ],
                        422
                    );
                }
                return $groupImage;
                //}
            } else {
                //el + 1 es para no meter un item de mas al carrito
                $totalItems = Cart::count() + $this->totalImage() + 1;

                if ($totalItems == 0) {
                    $totalItems = 1;
                }

                $amount = 0;

                $groupImage = GroupImage::find($request->id);
                $this->addItem($groupImage, $request->title);
                return $groupImage;
            }

            return response()->json(
                [
                    'errors' => ["Se alcanzo el maximo de items permitidos en el carrito"],
                ],
                422
            );
        }

        return response()->json(
            [
                'errors' => ["Este item ya esta en el carrito"],
            ],
            422
        );
    }

    public function addItem(Model $item, $name)
    {
        Cart::add(['id' => $item->id, 'name' => $name, 'qty' => 1, 'price' => 0,]);
    }

    public function itsInTheCart($id, $title)
    {
        return Cart::search(function ($cartItem, $rowId) use ($id, $title) {
            return $cartItem->id == $id && $cartItem->name == $title;
        });
    }

    public function delete($rowId)
    {
        Cart::remove($rowId);

        return redirect()->back()->with('success', 'Item eliminado del carrito');
    }
}
