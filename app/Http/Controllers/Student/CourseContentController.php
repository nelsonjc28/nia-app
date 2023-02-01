<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Enlist;

class CourseContentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Enlist $enlist, $enlist_lesson_id = null)
    {
        return view('student.courseContent.index',compact('enlist','enlist_lesson_id'));
    }
}
