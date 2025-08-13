<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Enlist;
use App\Models\EnlistLesson;
use App\Models\Lesson;
use App\Models\Pdf;
use App\Models\Response;
use App\Models\ActivityAnswer;
use App\Models\ActivityResponse;
use App\Models\AnotherFile;
use App\Models\Chapter;
use App\Models\Comment;
use App\Models\Compressed;
use App\Models\Image;
use Illuminate\Support\Facades\Auth;

class CurrentLessonController extends Controller
{
    protected const SIN_REALIZAR = 2;
    protected const RECHAZADO = 4;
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

    public function data(Enlist $enlist, $enlist_lesson_id = null, $position = null)
    {
        if ($enlist_lesson_id != null && $enlist_lesson_id != 0) {
            $enlistLesson = EnlistLesson::where('id', $enlist_lesson_id)->first();
        } else {
            if ($position != null) {
                $enlistLesson = EnlistLesson::join('lessons', 'enlist_lessons.lesson_id', '=', 'lessons.id')
                    ->select([
                        'enlist_lessons.id as id',
                        'enlist_lessons.enlist_id',
                        'enlist_lessons.lesson_id',
                        'enlist_lessons.status_lesson_id',
                        'lessons.position as position',
                    ])->where('enlist_lessons.enlist_id', $enlist->id)
                    ->where('lessons.position', $position)->first();

                // Si no existe enlistLesson, buscar la clase en el curso y crearla
                if ($enlistLesson == null) {
                    // Obtener los IDs de los capítulos del curso
                    $chapterIds = $this->getChapters($enlist->course_id);

                    // Buscar la lección con la posición especificada
                    $lesson = Lesson::whereIn('chapter_id', $chapterIds)
                        ->where('position', $position)
                        ->first();

                    if ($lesson) {
                        // Si la lección existe, crear el enlistLesson
                        $enlistLesson = EnlistLesson::create([
                            'enlist_id' => $enlist->id,
                            'lesson_id' => $lesson->id,
                            'status_lesson_id' => self::SIN_REALIZAR,
                        ]);
                    }
                }
            } else {
                $enlistLesson = EnlistLesson::join('lessons', 'enlist_lessons.lesson_id', '=', 'lessons.id')
                    ->select([
                        'enlist_lessons.id as id',
                        'enlist_lessons.enlist_id',
                        'enlist_lessons.lesson_id',
                        'enlist_lessons.status_lesson_id',
                        'lessons.position as position',
                    ])->where('enlist_lessons.enlist_id', $enlist->id)
                    ->where('enlist_lessons.status_lesson_id', self::SIN_REALIZAR)
                    ->orderBy('lessons.position', 'ASC')->first();
            }

            if ($enlistLesson == null) {
                $enlistLesson = EnlistLesson::where('enlist_id', $enlist->id)
                    ->where('status_lesson_id', self::APROBADO)
                    ->orderBy('created_at', 'DESC')->first();
            }
        }


        $lesson = $this->getDataLesson($enlistLesson->lesson, $enlistLesson);

        return response()->json([
            'enlist' => $enlistLesson,
            'lesson' => $lesson
        ]);
    }


    public function previousLesson(Enlist $enlist, $position)
    {
        $ids = $this->getChapters($enlist->course_id);

        $lessonPrevious = Lesson::whereIn('chapter_id', $ids)
            ->where('position', $position)->first();

        $enlistLesson = EnlistLesson::where('enlist_id', $enlist->id)
            ->where('lesson_id', $lessonPrevious->id)->first();

        $lesson = $this->getDataLesson($enlistLesson->lesson, $enlistLesson);

        return response()->json([
            'enlist' => $enlistLesson,
            'lesson' => $lesson
        ]);
    }


    public function getLesson(EnlistLesson $enlistLesson)
    {
        $lesson = $this->getDataLesson($enlistLesson->lesson, $enlistLesson);
        return response()->json([
            'enlist' => $enlistLesson,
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


    public function lastLesson(Enlist $enlist)
    {
        $course_id = $enlist->course_id;
        $ids = $this->getChapters($course_id);
        $lastLesson = $this->getLastLesson($ids);
        return response()->json($lastLesson);
    }

    public function getCourse(Enlist $enlist)
    {
        return response()->json($enlist->course);
    }

    public function getResponseTest(EnlistLesson $enlistLesson)
    {
        $activityAnswer = ActivityAnswer::where('enlist_lesson_id', $enlistLesson->id)
            ->orderBy('created_at', 'DESC')->first();

        return response()->json($activityAnswer);
    }

    public function getResponseFile(EnlistLesson $enlistLesson)
    {
        return response()->json($this->getFile($enlistLesson));
    }

    public function getFile($enlistLesson)
    {

        $file = Compressed::where('compressedable_id', $enlistLesson->id)
            ->where('compressedable_type', get_class($enlistLesson))->orderBy('id', 'DESC')->first();

        if ($file == null) {
            $image = Image::where('imageable_id', $enlistLesson->id)
                ->where('imageable_type', get_class($enlistLesson))->orderBy('id', 'DESC')->first();

            if ($image == null) {
                $pdf = Pdf::where('pdfable_id', $enlistLesson->id)
                    ->where('pdfable_type', get_class($enlistLesson))->orderBy('id', 'DESC')->first();
                if ($pdf == null) {
                    $anotherFile = AnotherFile::where('another_fileable_id', $enlistLesson->id)
                        ->where('another_fileable_type', get_class($enlistLesson))->orderBy('id', 'DESC')->first();
                    return $anotherFile;
                } else {
                    return $pdf;
                }
            } else {
                return $image;
            }
        } else {
            return $file;
        }
    }

    public function getObservation(EnlistLesson $enlistLesson)
    {
        $comment = Comment::where('activity_id', $enlistLesson->lesson->activity->id)
            ->where('user_id', Auth::user()->id)->orderBy('created_at', 'DESC')->first();
        return response()->json($comment);
    }

    public function getResponseMultiple(EnlistLesson $enlistLesson)
    {
        $lessonResource = $enlistLesson->lesson->activity;
        $multiple = $lessonResource->response->map(function (Response $response) use ($enlistLesson) {
            $activityResponse = ActivityResponse::where('enlist_lesson_id', $enlistLesson->id)
                ->where('response_id', $response->id)->first();
            return [
                $activityResponse,
                $activityResponse->attempt,
                $activityResponse->examHit,
            ];
        });
        return response()->json($multiple);
    }

    public function getDataLesson(Lesson $lesson, EnlistLesson $enlistLesson)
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
                $multiple = $lessonResource->response->map(function (Response $response) use ($enlistLesson) {

                    return [
                        'response' => $response,
                        'responseActivity' => ActivityResponse::where('response_id', $response->id)
                            ->where('enlist_Lesson_id', $enlistLesson->id)->first()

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
