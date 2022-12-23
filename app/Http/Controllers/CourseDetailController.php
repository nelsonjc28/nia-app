<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CourseDetailController extends Controller
{
    public function index(Course $course)
    {
        $listedUser = 0;

        if (Auth::check()) {
            $listedUser = Enlist::where('course_id', $course->id)->where('user_id', Auth::user()->id)->first();
        }
        return response()->view('student.courseDetail.index', compact('course', 'listedUser'));
    }
}
