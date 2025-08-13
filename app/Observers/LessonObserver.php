<?php

namespace App\Observers;

use App\Models\Chapter;
use App\Models\Lesson;
use Illuminate\Support\Facades\Log;

class LessonObserver
{
    /**
     * Handle the Lesson "created" event.
     *
     * @param  \App\Models\Lesson  $lesson
     * @return void
     */
    public function created(Lesson $lesson)
    {
        $lesson->position = $this->createPosition($lesson->chapter_id, $lesson->chapter->course_id);
        $lesson->save();
        
        // Asignar automáticamente la nueva lección a todos los estudiantes del curso
        $this->assignNewLessonToStudents($lesson);
    }

    /**
     * Handle the Lesson "updated" event.
     *
     * @param  \App\Models\Lesson  $lesson
     * @return void
     */
    public function updated(Lesson $lesson)
    {
        //
    }

    /**
     * Handle the Lesson "deleted" event.
     *
     * @param  \App\Models\Lesson  $lesson
     * @return void
     */
    public function deleted(Lesson $lesson)
    {
        $this->reorderLesson($lesson);
    }

    /**
     * Handle the Lesson "restored" event.
     *
     * @param  \App\Models\Lesson  $lesson
     * @return void
     */
    public function restored(Lesson $lesson)
    {
        //
    }

    /**
     * Handle the Lesson "force deleted" event.
     *
     * @param  \App\Models\Lesson  $lesson
     * @return void
     */
    public function forceDeleted(Lesson $lesson)
    {
        //
    }

    public function createPosition($chapter_id, $course_id)
    {
        $lastChapter = $this->isLastChapter($course_id, $chapter_id);

        $totalLessons = $this->totalLessons($course_id);
        //si es o no la ultima clase, y no existen mas clases entonces se crea la primera clase
        if (($lastChapter == false || $lastChapter == true) && ($totalLessons == 1)) {
            return $totalLessons;
        } else if ($lastChapter == false && $totalLessons > 1) {
            $lastLesson = $this->lastLessons($chapter_id);
            //verificamos que la consulta nos retorne la ultima posicion
            if ($lastLesson->position) {
                $newPosition = $lastLesson->position + 1;
                $this->addOneToHigherClasses($course_id, $newPosition);
                return $newPosition;
            } else {
                $newPosition = $this->lastLessonOfPreviousChapter($chapter_id)->position + 1;
                $this->addOneToHigherClasses($course_id, $newPosition);
                return $newPosition;
            }
        } else {


            //esta condicion se cumple cuando es el ultimo capitulo y la cantidad de lecciones es mayor que 0
            return $totalLessons;
        }
    }

    public function isLastChapter($course_id, $chapter_id)
    {
        $lastChapter = Chapter::select(['id', 'course_id', 'position'])->where('course_id', $course_id)
            ->orderBy('position', 'DESC')->first();

        return $lastChapter->id == $chapter_id;
    }

    public function totalLessons($course_id)
    {
        //obtiene el total de todas las clases de un curso
        $chaptersId = $this->chapterIds($course_id);
        return Lesson::select('chapter_id')->whereIn('chapter_id', $chaptersId)->count();
    }

    public function chapterIds($course_id)
    {
        return Chapter::where('course_id', $course_id)->pluck('id');
    }

    public function lastLessons($chapter_id)
    {
        return Lesson::select(['chapter_id', 'position'])->where('chapter_id', $chapter_id)
            ->orderBy('position', 'DESC')->first();
    }

    public function lastLessonOfPreviousChapter($chapter_id)
    {
        $actualPosition = Chapter::select(['id', 'position','course_id'])->where('id', $chapter_id)->first();

        $previousChapter = Chapter::select(['id', 'position','course_id'])
            ->where('position', '<', $actualPosition->position)
            ->where('course_id',$actualPosition->course_id)
            ->orderBy('position', 'DESC')->first();

        return $this->lastLessons($previousChapter->id);
    }

    public function addOneToHigherClasses($course_id, $newPosition)
    {
        $position = $newPosition - 1;
        $chaptersId = $this->chapterIds($course_id);
        Lesson::select(['id', 'position', 'chapter_id'])->whereIn('chapter_id', $chaptersId)
            ->where('position', '>', $position)->get()->each(function (Lesson $lesson) {
                $lesson->position = $lesson->position + 1;
                $lesson->save();
            });
    }

    public function reorderLesson(Lesson $lesson)
    {
        $chapterIds = $this->chapterIds($lesson->chapter->course_id);

        Lesson::whereIn('chapter_id', $chapterIds)->where('position', '>', $lesson->position)->get()
            ->each(function (Lesson $lesson) {
                $lesson->position = $lesson->position - 1;
                $lesson->save();
            });
    }

    /**
     * Asigna automáticamente una nueva lección a todos los estudiantes del curso
     */
    private function assignNewLessonToStudents(Lesson $lesson)
    {
        try {
            // Obtener el curso de la lección
            $course = $lesson->chapter->course;
            
            // Obtener todos los estudiantes inscritos en el curso
            $enlists = $course->enlists;
            
            $assignedCount = 0;
            $skippedCount = 0;

            foreach ($enlists as $enlist) {
                // Verificar si el estudiante ya está afiliado a esta lección
                $existingEnlistLesson = \App\Models\EnlistLesson::where('enlist_id', $enlist->id)
                    ->where('lesson_id', $lesson->id)
                    ->first();

                if (!$existingEnlistLesson) {
                    // Crear la afiliación del estudiante a la nueva lección
                    \App\Models\EnlistLesson::create([
                        'enlist_id' => $enlist->id,
                        'lesson_id' => $lesson->id,
                        'status_lesson_id' => 2, // SIN_REALIZAR
                    ]);
                    $assignedCount++;
                } else {
                    $skippedCount++;
                }
            }

            Log::info("Nueva lección {$lesson->title} asignada automáticamente a {$assignedCount} estudiantes del curso {$course->title}");
            
        } catch (\Exception $e) {
            Log::error("Error al asignar lección automáticamente: " . $e->getMessage());
        }
    }
}
