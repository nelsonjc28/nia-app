<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    protected const ACTIVE = 1;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function myResources()
    {
        $courseList = [];
        $categories = Category::select(['id', 'icon', 'name'])->get();
        $res = auth()->user()->resources;
        if ($res) {
            $res->each(function ($resource)  use (&$courseList){
                $resource->courses->each(function ($course) use (&$courseList) {
                    array_push($courseList, $course);
                });
            });
        }
        return response()->view('student.myResources.content', compact('courseList', 'categories'));
    }

    public function resourceCourses(Resource $resource)
    {
    }
}
