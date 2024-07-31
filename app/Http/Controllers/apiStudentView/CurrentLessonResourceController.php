<?php

namespace App\Http\Controllers\apiStudentView;

use App\Http\Controllers\Controller;
use App\Models\ActivityResponse;
use App\Models\ActivityResponseResource;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\EnlistLessonResource;
use App\Models\EnlistResource;
use App\Models\Lesson;
use App\Models\ResourceActivityAnswer;
use App\Models\ResourceComment;
use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CurrentLessonResourceController extends Controller
{
    protected const SIN_REALIZAR = 2;
    protected const APROBADO = 1;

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

    public function data(Course $course, $position = null)
    {
        $ids = $this->getChapters($course->id);
        if ($position != null) {
            $lessonNext = Lesson::whereIn('chapter_id', $ids)
                ->where('position', $position)->first();

            $lesson = Lesson::where('id', $lessonNext->id)->first();
        } else {
            $lesson = Lesson::whereIn('chapter_id', $ids)->orderBy('lessons.position', 'ASC')
                ->first();
            /* if ($lesson == null) {
                $enlistLesson = EnlistLessonResource::where('enlist_resource_id', $enlistResource->id)
                    ->where('status_lesson_id', self::APROBADO)->orderBy('updated_at', 'DESC')->first();
            } */
        }

        $lesson = $this->getDataLesson($lesson);

        return response()->json([
            'lesson' => $lesson
        ]);
    }


    public function previousLesson(Course $course, $position)
    {
        $ids = $this->getChapters($course->id);
        $lessonPrevious = Lesson::whereIn('chapter_id', $ids)
            ->where('position', $position)->first();


        $lesson = $this->getDataLesson($lessonPrevious);

        return response()->json([
            'lesson' => $lesson
        ]);
    }


    public function getLesson(Lesson $lesson)
    {
        $lesson = $this->getDataLesson($lesson);
        return response()->json([
            'lesson' => $lesson
        ]);
    }

    public function getChapters($course_id)
    {
        return Chapter::where('course_id', $course_id)->pluck('id');
    }

    public function getLastLesson($arrChapter_id)
    {
        $lastLesson = Lesson::whereIn('chapter_id', $arrChapter_id)->orderBy('position', 'DESC')->first();
        return $lastLesson->position;
    }


    public function lastLesson(Course $course)
    {
        $ids = $this->getChapters($course->id);
        $lastLesson = $this->getLastLesson($ids);
        return response()->json($lastLesson);
    }

    public function getCourse(EnlistResource $enlistResource)
    {
        return response()->json($enlistResource->course);
    }

    public function getResponseTest(EnlistLessonResource $enlistLessonResource)
    {
        $activityAnswer = ResourceActivityAnswer::where('enlist_lesson_resource_id', $enlistLessonResource->id)
            ->orderBy('created_at', 'DESC')->first();

        return response()->json($activityAnswer);
    }

    //public function getResponseTest(EnlistLessonResource $enlistLessonResource)
    //{
     //   $activityAnswer = ResourceActivityAnswer::where('enlist_lesson_resource_id', $enlistLessonResource->id)
     //       ->orderBy('created_at', 'DESC')->first();

    //    return response()->json($activityAnswer);
    //}

    public function getObservation(EnlistLessonResource $enlistLessonResource)
    {
        $comment = ResourceComment::where('activity_id', $enlistLessonResource->lesson->activity->id)
            ->where('user_id', Auth::user()->id)->orderBy('created_at', 'DESC')->first();
        return response()->json($comment);
    }

    public function getResponseMultiple(EnlistLessonResource $enlistLessonResource)
    {
        $lessonResource = $enlistLessonResource->lesson->activity;
        $multiple = $lessonResource->response->map(function (Response $response) use ($enlistLessonResource) {
            $activityResponseResource = ActivityResponseResource::where('enlist_lesson_resource_id', $enlistLessonResource->id)
                ->where('response_id', $response->id)->first();
            return [
                $activityResponseResource,
                $activityResponseResource->attempt,
                $activityResponseResource->examHit,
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
            $lessonResource = $lesson->image;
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
                        'responseActivity' => []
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
