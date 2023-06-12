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

    public function detailSearch(Request $request, Course $course)
    {
        // dd($course);
        $password = null;
        $category = $course->category;
        $listedUser = 0;
        $coursesCount = Course::where('user_id', $course->user->id)->count();
        $studentsCount = Enlist::where('course_id', $course->id)->count();
        if (Auth::check()) {
            $listedUserQuery = Enlist::where('course_id', $course->id)->where('user_id', Auth::user()->id)->first();
            $listedUser = $listedUserQuery != null ? $listedUserQuery->id : 0;
        }
        if ($request->password == $category->password) {
            $password = 1;
            return redirect()->route('coursedetail', [$course->id]);
        } else {
            if ($request->password == null) {
                return response()->view('student.courseDetail.detail2', compact('category', 'password', 'course', 'listedUser', 'coursesCount', 'studentsCount'));
            }
            return redirect()->back()->with('error', 'Clave incorrecta');
        }
    }
}
