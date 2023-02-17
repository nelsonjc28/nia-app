<?php

namespace App\Http\Controllers\apiResource;

use App\Http\Controllers\Controller;
use App\Models\EnlistResource;
use App\Models\Chapter;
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
        $totalLessons = $enlistResource->enlistLessonResource->count();
        $totalLessonsApproved =  $enlistResource->enlistLessonResource->where('status_lesson_id', self::APROBADO)->count();
        /* $classUserCount =  DB::table('enroll_class')->where('course_id', $this->id)
            ->where('user_id', $order->user_id)->count();
        $progressUserApproved  = DB::table('enroll_class')->where('course_id', $this->id)
            ->where('user_id', $order->user_id)
            ->where('approved', self::APPROVED)->count();*/
        return $totalLessonsApproved != 0 ? round(($totalLessonsApproved * 100) / $totalLessons) : 0;
    }
    public function data(EnlistResource $enlistResource)
    { 
        $menu = Chapter::where('course_id', $enlistResource->course_id)->orderBy('position', 'ASC')
            ->get()->map(function (Chapter $chapter) use ($enlistResource) {
                $lessons = Lesson::join('enlist_lesson_resources', 'lessons.id', '=', 'enlist_lesson_resources.lesson_id')
                    ->select([
                        'lessons.id as id',
                        'lessons.title as lesson_title',
                        'lessons.position as lesson_position',
                        'enlist_lesson_resources.id as enlist_lessons_id',
                        'enlist_lesson_resources.status_lesson_id',
                    ])->where('enlist_lesson_resources.enlist_resource_id', $enlistResource->id)
                    ->where('lessons.chapter_id', $chapter->id)
                    ->orderBy('lessons.position')->get();

                return [$chapter, $lessons];
            });

        return response()->json($menu);
    }
}
