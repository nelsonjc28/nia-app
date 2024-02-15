<?php

namespace App\Http\Controllers\Student;

use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\GroupImage;
use App\Models\Package;
use FontLib\Table\Type\name;
use Illuminate\Database\Eloquent\Model;

class ShoppingcartController extends Controller
{

    public function totalCart()
    {
        return Cart::count();
    }

    public function index()
    {
        /* Cart::destroy(); */
        $categories = Category::select(['id', 'icon', 'name'])->get();

        $cart = Cart::content();
        $total = 0;
        $totalItems = Cart::count();

        /* dd($totalItems); */
        $amount = Package::where('from', '<=', $totalItems)
            ->where('to', '>=', $totalItems)->first();

        if ($amount != null) {
            $total = $amount->price;
        }

        return view('student.photo.index', compact('categories', 'cart', 'total', 'totalItems'));
    }

    public function store(Request $request)
    {

        if (count($this->itsInTheCart($request->id, $request->title)) != 1) {

            $totalItems = Cart::count();

            if ($totalItems == 0) {
                $totalItems = 1;
            }

            $amount = Package::where('from', '<=', $totalItems)
                ->where('to', '>=', $totalItems)->first();

            if ($amount != null) {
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
        Cart::add(['id' => $item->id, 'name' => $name, 'qty' => 1, 'price' => $item->price,]);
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
