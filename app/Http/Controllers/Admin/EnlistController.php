<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enlist;

class EnlistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function data($query = null)
    {
        
        $categories = Enlist::query()/* where('role_id', self::INSTRUCTOR) */;
        if ($query) {
            $categories = $categories->where('name', 'LIKE', '%' . $query . '%');
        }

        $categories = $categories->groupBy('id')->paginate(12);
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
        return response()->view('admin.category.index');
    }

}
