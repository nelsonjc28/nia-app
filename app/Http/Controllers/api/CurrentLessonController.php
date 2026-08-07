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
use Illuminate\Support\Facades\Log;
use App\Support\LessonAccess;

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

    public function data(Enlist $enlist, $enlist_lesson_id = null, $position = null)
    {
        try {
            LessonAccess::abortUnlessEnlistAccessible($enlist);
        } catch (\Throwable $e) {
            Log::error('Acceso denegado al cargar lección', [
                'enlist_id' => $enlist->id ?? null,
                'enlist_lesson_id' => $enlist_lesson_id ?? null,
                'position' => $position ?? null,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
            ]);
            throw $e;
        }

        try {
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

            if ($enlistLesson == null) {
                Log::warning('No se encontró lección para cargar', [
                    'enlist_id' => $enlist->id ?? null,
                    'enlist_lesson_id' => $enlist_lesson_id ?? null,
                    'position' => $position ?? null,
                    'user_id' => Auth::id(),
                ]);

                return response()->json(['error' => 'No se encontró la lección solicitada.'], 404);
            }

            $lesson = $this->getDataLesson($enlistLesson->lesson, $enlistLesson);

            return response()->json([
                'enlist' => $enlistLesson,
                'lesson' => $lesson,
            ]);
        } catch (\Throwable $e) {
            Log::error('Error al cargar lección', [
                'enlist_id' => $enlist->id ?? null,
                'enlist_lesson_id' => $enlist_lesson_id ?? null,
                'position' => $position ?? null,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['error' => 'No se pudo cargar la lección.'], 500);
        }
    }

    public function previousLesson(Enlist $enlist, $position)
    {
        try {
            LessonAccess::abortUnlessEnlistAccessible($enlist);

            $ids = $this->getChapters($enlist->course_id);

            $lessonPrevious = Lesson::whereIn('chapter_id', $ids)
                ->where('position', $position)->first();

            if ($lessonPrevious == null) {
                Log::warning('No se encontró la lección anterior', [
                    'enlist_id' => $enlist->id ?? null,
                    'position' => $position ?? null,
                    'user_id' => Auth::id(),
                ]);

                return response()->json(['error' => 'No se encontró la lección anterior.'], 404);
            }

            $enlistLesson = EnlistLesson::where('enlist_id', $enlist->id)
                ->where('lesson_id', $lessonPrevious->id)->first();

            if ($enlistLesson == null) {
                $enlistLesson = EnlistLesson::create([
                    'enlist_id' => $enlist->id,
                    'lesson_id' => $lessonPrevious->id,
                    'status_lesson_id' => self::SIN_REALIZAR,
                ]);
            }

            $lesson = $this->getDataLesson($enlistLesson->lesson, $enlistLesson);

            return response()->json([
                'enlist' => $enlistLesson,
                'lesson' => $lesson,
            ]);
        } catch (\Throwable $e) {
            Log::error('Error al cargar lección anterior', [
                'enlist_id' => $enlist->id ?? null,
                'position' => $position ?? null,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['error' => 'No se pudo cargar la lección anterior.'], 500);
        }
    }

    public function getLesson(EnlistLesson $enlistLesson)
    {
        try {
            LessonAccess::abortUnlessEnlistLessonAccessible($enlistLesson);

            $lesson = $this->getDataLesson($enlistLesson->lesson, $enlistLesson);

            return response()->json([
                'enlist' => $enlistLesson,
                'lesson' => $lesson,
            ]);
        } catch (\Throwable $e) {
            Log::error('Error al cargar lección', [
                'enlist_lesson_id' => $enlistLesson->id ?? null,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['error' => 'No se pudo cargar la lección.'], 500);
        }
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
        try {
            LessonAccess::abortUnlessEnlistAccessible($enlist);

            $course_id = $enlist->course_id;
            $ids = $this->getChapters($course_id);
            $lastLesson = $this->getLastLesson($ids);

            return response()->json($lastLesson);
        } catch (\Throwable $e) {
            Log::error('Error al obtener la última lección', [
                'enlist_id' => $enlist->id ?? null,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['error' => 'No se pudo obtener la última lección.'], 500);
        }
    }

    public function getCourse(Enlist $enlist)
    {
        try {
            LessonAccess::abortUnlessEnlistAccessible($enlist);

            return response()->json($enlist->course);
        } catch (\Throwable $e) {
            Log::error('Error al obtener el curso de la inscripción', [
                'enlist_id' => $enlist->id ?? null,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['error' => 'No se pudo obtener el curso.'], 500);
        }
    }

    public function getResponseTest(EnlistLesson $enlistLesson)
    {
        try {
            LessonAccess::abortUnlessEnlistLessonAccessible($enlistLesson);

            $activityAnswer = ActivityAnswer::where('enlist_lesson_id', $enlistLesson->id)
                ->orderBy('created_at', 'DESC')->first();

            return response()->json($activityAnswer);
        } catch (\Throwable $e) {
            Log::error('Error al obtener la respuesta del ensayo', [
                'enlist_lesson_id' => $enlistLesson->id ?? null,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['error' => 'No se pudo obtener la respuesta.'], 500);
        }
    }

    public function getResponseFile(EnlistLesson $enlistLesson)
    {
        try {
            LessonAccess::abortUnlessEnlistLessonAccessible($enlistLesson);

            return response()->json($this->getFile($enlistLesson));
        } catch (\Throwable $e) {
            Log::error('Error al obtener el archivo de la actividad', [
                'enlist_lesson_id' => $enlistLesson->id ?? null,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['error' => 'No se pudo obtener el archivo.'], 500);
        }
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
        try {
            LessonAccess::abortUnlessEnlistLessonAccessible($enlistLesson);

            $comment = Comment::where('activity_id', $enlistLesson->lesson->activity->id)
                ->where('user_id', Auth::user()->id)->orderBy('created_at', 'DESC')->first();
            return response()->json($comment);
        } catch (\Throwable $e) {
            Log::error('Error al obtener la observación', [
                'enlist_lesson_id' => $enlistLesson->id ?? null,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['error' => 'No se pudo obtener la observación.'], 500);
        }
    }

    public function getResponseMultiple(EnlistLesson $enlistLesson)
    {
        try {
            LessonAccess::abortUnlessEnlistLessonAccessible($enlistLesson);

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
        } catch (\Throwable $e) {
            Log::error('Error al obtener respuestas de selección múltiple', [
                'enlist_lesson_id' => $enlistLesson->id ?? null,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['error' => 'No se pudieron obtener las respuestas.'], 500);
        }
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
            if ($lessonResource !== null && $lessonResource->activity_type_id == self::SELECCION_MULTIPLE) {
                $multiple = $lessonResource->response->map(function (Response $response) use ($enlistLesson) {
                    return [
                        'response' => $response,
                        'responseActivity' => ActivityResponse::where('response_id', $response->id)
                            ->where('enlist_Lesson_id', $enlistLesson->id)->first(),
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
            'selectMultiple' => $multiple,
        ];
    }
}