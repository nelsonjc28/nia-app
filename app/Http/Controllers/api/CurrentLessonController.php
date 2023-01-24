<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Enlist;
use App\Models\EnlistLesson;
use App\Models\Lesson;
use App\Models\Pdf;
use App\Models\Response;

class CurrentLessonController extends Controller
{
    protected const SIN_REALIZAR = 2;

    protected const VIDEO = 1;
    protected const IMAGE = 2;
    protected const COMPRESSED = 3;
    protected const PDF = 4;
    protected const ACTIVITY = 5;
    protected const READ = 6;

    protected const ENSAYO = 1;
    protected const SELECCION_MULTIPLE = 2;
    protected const SUBIR_ARCHIVO = 3;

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

    public function getResponseMultiple(EnlistLesson $enlistLesson)
    {
        $lessonResource = $enlistLesson->lesson->activity;
        $multiple = $lessonResource->response->map(function (Response $response) {

            return [
                $response->activityResponse,
                $response->activityResponse->attempt,
                $response->activityResponse->examHit,
            ];
        });
        return response()->json($multiple);
    }

    public function getDataLesson(Lesson $lesson)
    {
        $multiple = null;
        if ($lesson->lesson_type_id == self::VIDEO) {
            $lessonResource = $lesson->video;
        } else if ($lesson->lesson_type_id == self::IMAGE) {
            dd($lesson);
        } else if ($lesson->lesson_type_id == self::COMPRESSED) {
            $lessonResource = $lesson->compressed;
        } else if ($lesson->lesson_type_id == self::PDF) {
            $lessonResource = $lesson->pdf;
        } else if ($lesson->lesson_type_id == self::ACTIVITY) {
            $lessonResource = $lesson->activity;
            if ($lessonResource->activity_type_id == self::SELECCION_MULTIPLE) {
                $multiple = $lessonResource->response->map(function (Response $response) {

                    return [
                        'response' => $response,
                        'responseActivity' => $response->activityResponse
                    ];
                });
            }
        } else if ($lesson->lesson_type_id == self::READ) {
            $lessonResource = $lesson->read;
        }
        return [
            'lessonContent' => $lesson,
            'lesson_type_id' => $lesson->lesson_type_id,
            'lessonResource' => $lessonResource,
            'selectMultiple' => $multiple
        ];
    }
}
