<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class SubcategoryCoursesController extends Controller
{
    protected const ACTIVE = 1;

    public function index(Subcategory $subcategory)
    {
        $courses = Course::where('subcategory_id', $subcategory->id)->where('state_id', self::ACTIVE)->orderBy('position', 'ASC')->paginate(20);
        $categories = Category::all();

        return view('subcategoryCourses.index', compact('subcategory', 'courses', 'categories'));
    }
}
