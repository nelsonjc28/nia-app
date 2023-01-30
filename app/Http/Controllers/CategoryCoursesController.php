<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class CategoryCoursesController extends Controller
{
    protected const ACTIVE = 1;
    /* public function __construct()
    {
        $this->middleware('auth');
    } */

    public function index(Category $category)
    {
        $courses = Course::where('category_id', $category->id)->where('state_id', self::ACTIVE)
        ->orderBy('id', 'DESC')->paginate(12);

        return view('categoryCourses.index', compact('category', 'courses'));
    }
}
