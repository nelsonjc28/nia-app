<?php

namespace App\Observers;

use App\Models\Chapter;
use App\Models\Lesson;
use App\Support\ReindexCourseLessons;

class ChapterObserver
{
    use ReindexCourseLessons;

    /**
     * Handle the Chapter "created" event.
     */
    public function created(Chapter $chapter): void
    {
        //
    }

    /**
     * Handle the Chapter "updated" event.
     */
    public function updated(Chapter $chapter): void
    {
        //
    }

    /**
     * Handle the Chapter "deleted" event.
     *
     * Se ejecuta tanto en soft delete como en delete real.
     * Al eliminar un capítulo, se reindexan las posiciones
     * de los capítulos y lecciones restantes del curso.
     */
    public function deleted(Chapter $chapter): void
    {
        // Marcar para que LessonObserver sepa que viene de un borrado de capítulo
        LessonObserver::$deletingFromChapter = true;

        $courseId = $chapter->course_id;

        // Reindexar capítulos restantes (excluye soft deleted)
        $this->reindexCourseChapters($courseId);

        // Reindexar lecciones restantes (excluye soft deleted)
        $this->reindexCourseLessons($courseId);
    }

    /**
     * Handle the Chapter "restored" event.
     */
    public function restored(Chapter $chapter): void
    {
        //
    }

    /**
     * Handle the Chapter "force deleted" event.
     */
    public function forceDeleted(Chapter $chapter): void
    {
        //
    }
}
