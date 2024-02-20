<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Subcategory;

class SubcategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except("get");
    }


    public function data($query = null)
    {

        $subcategories = Subcategory::query()/* where('role_id', self::INSTRUCTOR) */;
        if ($query != 'null') {
            $subcategories = $subcategories->where('name', 'LIKE', '%' . $query . '%');
        }

        $subcategories = $subcategories->groupBy('id')->paginate(20);
        return response()->json([
            view('admin.subcategory.section.tcontent', compact('subcategories'))->render(),
            view('admin.subcategory.section.pagination', compact('subcategories'))->render(),
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        return response()->view('admin.subcategory.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string:250',
            'icon' => 'required|string|max:250',
            'state_id' => 'required|integer',
            'category_id' => 'required|integer',
        ]);

        $subcategory = Subcategory::create([
            'name' => $request->name,
            'icon' => $request->icon,
            'state_id' => $request->state_id,
            'category_id' => $request->category_id,
            'password' => $request->password,
        ]);

        return response()->json([
            $subcategory,
            $subcategory->state,
            $subcategory->category,
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Subcategory $subcategory)
    {
        return response()->json([
            $subcategory,
            $subcategory->state,
            $subcategory->category,
        ]);
    }

    public function get($category_id)
    {
        $subcategories = Subcategory::where('category_id', $category_id)->get();
        return response()->json($subcategories);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Subcategory $subcategory)
    {

        $request->validate([
            'name' => 'required|string:250',
            'icon' => 'required|string|max:250',
            'state_id' => 'required|integer',
            'category_id' => 'required|integer',
        ]);
        //se extrae el anterior icono para enviarlo al front y eliminar la clase
        $oldIcon = $subcategory->icon;

        $subcategory->update([
            'name' => $request->name,
            'icon' => $request->icon,
            'state_id' => $request->state_id,
            'category_id' => $request->category_id,
            'password' => $request->password ? $request->password : $subcategory->password,
        ]);

        return response()->json([
            $subcategory,
            $subcategory->state,
            $oldIcon,
            $subcategory->category,

        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete(Subcategory $subcategory)
    {
        $subcategory->delete();

        return response()->json($subcategory);
    }
}
