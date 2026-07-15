<?php

namespace App\Support;

use App\Models\Chapter;
use App\Models\Lesson;

trait ReindexCourseLessons
{
    /**
     * Reindexa todas las posiciones de lecciones de un curso
     * asignando 1, 2, 3... en orden secuencial global
     * según el orden de capítulos y la posición dentro de cada capítulo.
     */
    public function reindexCourseLessons($courseId): void
    {
        $position = 0;

        $chapters = Chapter::where('course_id', $courseId)
            ->orderBy('position', 'ASC')
            ->get();

        foreach ($chapters as $chapter) {
            $lessons = Lesson::where('chapter_id', $chapter->id)
                ->orderBy('position', 'ASC')
                ->get();

            foreach ($lessons as $lesson) {
                $position++;
                if ($lesson->position !== $position) {
                    $lesson->position = $position;
                    $lesson->saveQuietly();
                }
            }
        }
    }

    /**
     * Reindexa las posiciones de los capítulos de un curso
     * asignando 1, 2, 3... en orden secuencial.
     */
    public function reindexCourseChapters($courseId): void
    {
        $position = 0;

        $chapters = Chapter::where('course_id', $courseId)
            ->orderBy('position', 'ASC')
            ->get();

        foreach ($chapters as $chapter) {
            $position++;
            if ($chapter->position !== $position) {
                $chapter->position = $position;
                $chapter->saveQuietly();
            }
        }
    }
}
