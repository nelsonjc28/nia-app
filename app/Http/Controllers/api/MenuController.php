<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Enlist;
use App\Models\Lesson;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    protected const APROBADO = 1;

    public function __construct()
    {
        $this->middleware('auth');
    }
    public function getCLientProgress(Enlist $enlist)
    {
        $totalLessons = $enlist->enlistLessons->count();
        $totalLessonsApproved =  $enlist->enlistLessons->where('status_lesson_id', self::APROBADO)->count();
        /* $classUserCount =  DB::table('enroll_class')->where('course_id', $this->id)
            ->where('user_id', $order->user_id)->count();
        $progressUserApproved  = DB::table('enroll_class')->where('course_id', $this->id)
            ->where('user_id', $order->user_id)
            ->where('approved', self::APPROVED)->count();*/
        return $totalLessonsApproved != 0 ? round(($totalLessonsApproved * 100) / $totalLessons) : 0;
    }
    public function data(Enlist $enlist)
    {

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
