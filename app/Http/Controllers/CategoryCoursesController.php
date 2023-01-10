<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class CategoryCoursesController extends Controller
{
    /* public function __construct()
    {
        $this->middleware('auth');
    } */

    public function index(Category $category)
    {
        $courses = Course::where('category_id', $category->id)->orderBy('id', 'DESC')->paginate(12);

        return view('categoryCourses.index', compact('category', 'courses'));
    }
}
