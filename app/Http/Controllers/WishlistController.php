<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $categories = Category::all();
        $wishlist = Wishlist::where('user_id', Auth::user()->id)->get();
        return view('student.wishlist.index', compact('wishlist','categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required',
        ]);

        $findWhislis = Wishlist::where('course_id', $request->course_id)
            ->where('user_id', Auth::user()->id)->count();

        if ($findWhislis == 0) {
            $whislis = Wishlist::create([
                'course_id' => $request->course_id,
                'user_id' => Auth::user()->id,
            ]);
            $message = 'Curso agregado a favoritos';
        } else {
            $whislis = Wishlist::where('course_id', $request->course_id)
                ->where('user_id', Auth::user()->id)->first();
            $whislis->delete();
            $message = 'Curso eliminado favoritos';
        }

        return redirect()->back()->with('message', $message);
    }
}
