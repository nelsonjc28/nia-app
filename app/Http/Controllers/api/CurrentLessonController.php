<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Enlist;
use App\Models\EnlistLesson;
use App\Models\Lesson;
use App\Models\Pdf;

class CurrentLessonController extends Controller
{
    protected const SIN_REALIZAR = 2;

    protected const VIDEO = 1;
    protected const IMAGE = 2;
    protected const COMPRESSED = 3;
    protected const PDF = 4;
    protected const ACTIVITY = 5;
    protected const READ = 6;

    /* public function __construct()
    {
        $this->middleware('auth');
    } */

    public function data(Enlist $enlist)
    {
        $enlistLesson = EnlistLesson::where('enlist_id', $enlist->id)
            ->where('status_lesson_id', self::SIN_REALIZAR)->first();

        $lesson = $this->getDataLesson($enlistLesson->lesson);

        return response()->json([
            'enlist' => $enlistLesson,
            'lesson' => $lesson
        ]);
    }

    public function getLesson(EnlistLesson $enlistLesson)
    {
        $lesson = $this->getDataLesson($enlistLesson->lesson);
        return response()->json([
            'enlist' => $enlistLesson,
            'lesson' => $lesson
        ]);
    }

    public function getResponseTest(EnlistLesson $enlistLesson)
    {
        return response()->json($enlistLesson->activityAnswer);
    }

    public function getDataLesson(Lesson $lesson)
    {
        if ($lesson->lesson_type_id == self::VIDEO) {
        } else if ($lesson->lesson_type_id == self::IMAGE) {
        } else if ($lesson->lesson_type_id == self::COMPRESSED) {
        } else if ($lesson->lesson_type_id == self::PDF) {
            $lessonResource = $lesson->pdf;
        } else if ($lesson->lesson_type_id == self::ACTIVITY) {
            $lessonResource = $lesson->activity;
        } else if ($lesson->lesson_type_id == self::READ) {
            $lessonResource = $lesson->read;
        }

        return [
            'lessonContent' => $lesson,
            'lesson_type_id' => $lesson->lesson_type_id,
            'lessonResource' => $lessonResource
        ];
    }
}
