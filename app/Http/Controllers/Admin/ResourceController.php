<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function data($query = null)
    {
        $categories = Category::query()/* where('role_id', self::INSTRUCTOR) */;
        if ($query) {
            $categories = $categories->where('name', 'LIKE', '%' . $query . '%');
        }

        $categories = $categories->groupBy('id')->paginate(12);
        // return response()->json($categories);

        return response()->json([
            view('admin.category.section.tcontent', compact('categories'))->render(),
            view('admin.category.section.pagination', compact('categories'))->render(),
        ]);
    }

    public function getCategories(Request $request)
    {
        $categoriesQuery = Category::query();
        if ($request->term) {
            $categoriesQuery->where('name', 'LIKE', '%' . $request->term . '%');
        }
        $categories = $categoriesQuery->get()->map(function ($category) {
            return ['id' => $category->id, 'text' => $category->name];
        });

        return response()->json($categories);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        return response()->view('admin.resource.index');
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
        ]);

        $category = Category::create([
            'name' => $request->name,
            'icon' => $request->icon,
            'state_id' => $request->state_id,
            'password' => $request->password,
        ]);

        return response()->json([
            $category,
            $category->state,
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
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
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {

        $request->validate([
            'name' => 'required|string:250',
            'icon' => 'required|string|max:250',
            'state_id' => 'required|integer',
        ]);
        //se extrae el anterior icono para enviarlo al front y eliminar la clase
        $oldIcon = $category->icon;

        $category->update([
            'name' => $request->name,
            'icon' => $request->icon,
            'state_id' => $request->state_id,
            'password' => $request->password ? $request->password : $category->password,
        ]);

        return response()->json([
            $category,
            $category->state,
            $oldIcon,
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
