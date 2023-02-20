<?php

namespace App\Http\Controllers\apiStudentView;

use App\Http\Controllers\Controller;
use App\Models\EnlistResource;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    protected const APROBADO = 1;

    public function __construct()
    {
        $this->middleware('auth');
    }
    public function getCLientProgress(EnlistResource $enlistResource)
    {

        return 0;
    }
    public function data(Course $course)
    {
        $menu = Chapter::where('course_id', $course->id)->orderBy('position', 'ASC')
            ->get()->map(function (Chapter $chapter) {
                $lessons = Lesson::where('lessons.chapter_id', $chapter->id)
                    ->orderBy('lessons.position')->get();

                return [$chapter, $lessons];
            });

        return response()->json($menu);
    }
}
