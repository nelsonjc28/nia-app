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
        dd(auth()->user()->resources);
        $courseList = [];
        $resources = auth()->user()->resources;
        $categories = Category::select(['id', 'icon', 'name'])->get();
        /* auth()->user()->resources->each(function ($resource) use (&$courseList) {
            $resource->courses->each(function ($course) use (&$courseList) {
                array_push($courseList, $course->toArray());
            });
        }); */
        return response()->view('student.myResources.index', compact('resources', 'categories'));
    }

    public function resourceCourses(Resource $resource)
    {
        $courseList = [];
        $categories = Category::select(['id', 'icon', 'name'])->get();
        $res = auth()->user()->resources->where('id', $resource->id)
            ->where('state_id', self::ACTIVE)->first();
        if ($res) {
            $res->courses->each(function ($course) use (&$courseList) {
                array_push($courseList, $course);
            });
        }
        return response()->view('student.myResources.content', compact('courseList', 'resource', 'categories'));
    }
}
