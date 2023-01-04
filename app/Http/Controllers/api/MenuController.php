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
    public function data(Enlist $enlist)
    {

        $menu = Chapter::where('course_id', $enlist->course_id)->orderBy('position', 'ASC')
            ->get()->map(function (Chapter $chapter) {

                $lessons = Lesson::join('enlist_lessons', 'lessons.id', '=', 'enlist_lessons.lesson_id')
                    ->select([
                        'lessons.id as id',
                        DB::raw("JSON_UNQUOTE (json_extract(lessons.title,'$.es')) as lesson_title"),
                        'lessons.position as lesson_position',
                        'enlist_lessons.id as enlist_lessons_id',
                        'enlist_lessons.status_lesson_id',
                    ])->where('lessons.chapter_id', $chapter->id)
                    ->orderBy('lessons.position')->get();

                return [$chapter, $lessons];
            });

        return response()->json($menu);
    }
}
