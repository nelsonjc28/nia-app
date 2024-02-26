<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Session;

class CategoryCoursesController extends Controller
{
    protected const ACTIVE = 1;
    /* public function __construct()
    {
        $this->middleware('auth');
    } */

    public function index(Category $category, Subcategory $subcategory)
    {
        $password = null;
        $categories = Category::select(['id', 'icon', 'name'])->get();
        $courses = Course::where('category_id', $category->id)->where('state_id', self::ACTIVE)
            ->orderBy('position', 'asc')->paginate(20);

        return view('categoryCourses.index', compact('category', 'categories', 'subcategory', 'courses', 'password'));
    }

    public function unlock(Request $request, Subcategory $subcategory)
    {
        $password = null;
        if ($request->password == $subcategory->password) {
            $password = 1;
        } else {
            return redirect()->back()->withErrors(['error' => 'Clave incorrecta']);;
        }

        return redirect()->route('subcategoryCourses', $request->subcategory_id);
    }

    public function unlocked(Request $request, Category $category)
    {
        $categories = Category::select(['id', 'icon', 'name'])->get();
        $courses = Course::where('category_id', $category->id)->where('state_id', self::ACTIVE)
            ->orderBy('position', 'asc')->paginate(20);
        $password = 1;

        return view('categoryCourses.index', compact('category', 'categories', 'courses', 'password'));
    }
}
