<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryCoursesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Category $course)
    {
        
    }

}
