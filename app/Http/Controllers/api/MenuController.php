<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Enlist;
use App\Models\Lesson;
use App\Support\ClientCourseProgress;
use App\Support\LessonAccess;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function getCLientProgress(Enlist $enlist)
    {
        LessonAccess::abortUnlessEnlistAccessible($enlist);

        return ClientCourseProgress::percent($enlist);
    }
    public function data(Enlist $enlist)
    {
        LessonAccess::abortUnlessEnlistAccessible($enlist);

        $menu = Chapter::where('course_id', $enlist->course_id)->orderBy('position', 'ASC')
            ->get()->map(function (Chapter $chapter) use ($enlist) {

                $lessons = Lesson::join('enlist_lessons', function ($join) use ($enlist) {
                    $join->on('lessons.id', '=', 'enlist_lessons.lesson_id')->where('enlist_lessons.enlist_id', $enlist->id);
                })
                    ->select([
                        'lessons.id as id',
                        'lessons.title as lesson_title',
                        'lessons.position as lesson_position',
                        'enlist_lessons.enlist_id',
                        'enlist_lessons.id as enlist_lessons_id',
                        'enlist_lessons.status_lesson_id',
                    ])->where('lessons.chapter_id', $chapter->id)
                    ->orderBy('lessons.position','ASC')->get();

                return [$chapter, $lessons];
            });

        return response()->json($menu);
    }
}
