<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use App\Models\CourseFront;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        /*  $this->middleware('auth'); */
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $courses = CourseFront::with('course')->get()->map(function ($courseFront) {
            return [
                'id' => $courseFront->course_id,
                'title' => $courseFront->course->title,
                'sub_short_detail' => $courseFront->course->sub_short_detail,
                'category' => $courseFront->course->category->name,
                'image' => $courseFront->course->image->image,
            ];
        });

        $categories = Category::select(['id', 'name'])->get();

        return view('home', compact('courses', 'categories'));
    }
}
