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
        $coursesCount = Course::where('user_id', $course->user->id)->count();
        $studentsCount = Enlist::where('course_id', $course->id)->count();
        if (Auth::check()) {
            $listedUserQuery = Enlist::where('course_id', $course->id)->where('user_id', Auth::user()->id)->first();
            $listedUser = $listedUserQuery != null ? $listedUserQuery->id : 0;
        }
        return response()->view('student.courseDetail.index', compact('course', 'listedUser', 'coursesCount', 'studentsCount'));
    }
}
