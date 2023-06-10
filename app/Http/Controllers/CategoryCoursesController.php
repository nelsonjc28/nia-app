<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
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

    public function index(Category $category)
    {
        $password = null;
        $categories = Category::select(['id', 'icon', 'name'])->get();
        $courses = Course::where('category_id', $category->id)->where('state_id', self::ACTIVE)
            ->orderBy('position', 'asc')->paginate(20);

        return view('categoryCourses.index', compact('category', 'categories', 'courses', 'password'));
    }

    public function unlock(Request $request, Category $category)
    {
        $password = null;
        if ($request->password == $category->password) {
            $password = 1;
        } else {
            return redirect()->back()->with('error','Clave incorrecta');
        }

        return redirect()->route('categoryCourses.unlocked', $category->id);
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
