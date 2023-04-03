<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use Illuminate\Http\Request;

class SelectMultipleController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function data($query = null)
    {
        $lessons = Lesson::query();
        if ($query) {
            $lesson = $lessons->where('title', 'LIKE', '%' . $query . '%')
                ->orWhere('position', 'LIKE', '%' . $query . '%');
        }

        $lessons = $lessons->groupBy('id')->orderBy('position', 'ASC')->paginate(20);
        return response()->json([
            view('admin.course.sectionLesson.tcontent', compact('lessons'))->render(),
            view('admin.course.sectionLesson.pagination', compact('lessons'))->render(),
        ]);
    }

    public function index(Lesson $lesson)
    {
        return view('admin.course.selectMultiple.index', compact('lesson'));
    }
}
