<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Category;
use App\Models\CourseFront;

class CoursePositionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function data($search = null)
    {

        $coursesFrontQuery = CourseFront::with('course')->get();

        $coursesFront = $coursesFrontQuery->map(function ($courseFront) {
            return ['course_id' => $courseFront->course_id, 'title' => $courseFront->course->title];
        });

        $coursesFrontId = $coursesFrontQuery->map(function ($courseFront) {
            return $courseFront->course_id;
        });

        $categories = Category::get()->map(function (Category $category) use ($search, $coursesFrontId) {

            $courses = Course::select(['id', 'title', 'category_id', 'state_id'])->where('category_id', $category->id)->where('state_id', '1')
                ->whereNotIn('id', $coursesFrontId);

            if ($search != 'null') {
                $courses = $courses->where('title', 'LIKE', '%' . $search . '%');
            }
            return [$category, $courses->get()];
        });

        return response()->json([$categories, $coursesFront]);
    }

    public function index()
    {
        return view('admin.coursePosition.index');
    }

    public function store(Request $request)
    {
        CourseFront::truncate();
        if ($request->front) {
            foreach ($request->front as $item) {
                CourseFront::create([
                    'course_id' => $item
                ]);
            }
        }


        return $request->front;
    }
}
