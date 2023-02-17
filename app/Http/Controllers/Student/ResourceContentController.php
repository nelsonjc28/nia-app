<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\EnlistResource;
use Illuminate\Http\Request;

class ResourceContentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(EnlistResource $enlistResource, $enlist_lesson_id = null)
    {
        return view('student.resourceContent.index',compact('enlistResource','enlist_lesson_id'));
    }
}
