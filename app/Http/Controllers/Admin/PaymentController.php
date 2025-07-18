<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function data($query = null)
    {
        $payments = Payment::query()/* where('role_id', self::INSTRUCTOR) */;

        $payments = $payments->orderBy('id','DESC')->get();

        return response()->json([
            view('admin.payment.section.tcontent', compact('payments'))->render(),
            /* view('admin.payment.section.pagination', compact('payments'))->render(), */
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        return response()->view('admin.payment.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function show(Category $category)
    {
        return response()->json([
            $category,
            $category->state,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete(Category $category)
    {
        $category->delete();

        return response()->json($category);
    }
}
