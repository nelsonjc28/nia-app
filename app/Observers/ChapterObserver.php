<?php

namespace App\Observers;

use App\Models\Chapter;
use App\Models\Lesson;

class ChapterObserver
{
    /**
     * Handle the Chapter "created" event.
     *
     * @param  \App\Models\Chapter  $chapter
     * @return void
     */
    public function created(Chapter $chapter)
    {
        //
    }

    /**
     * Handle the Chapter "updated" event.
     *
     * @param  \App\Models\Chapter  $chapter
     * @return void
     */
    public function updated(Chapter $chapter)
    {
        /* $startingPointPosition = 0;
        //validamos que la nueva posicion sea mayor que 1
        if ($chapter->position > 1) {
            $previousChapter = $this->getPreviousChapter($chapter->course_id, $chapter->position);
            $lastCLass = $this->getLasttCLassOfChapter($previousChapter->id);
            //la ultima clase del capitulo actual  para saber hasta donde actualizar
            $lastCLassOfCHapter = $this->getLasttCLassOfChapter($chapter->id);
            // punto de partida para las nuevas posiciones
            $startingPointPosition = $lastCLass->position + 1;
            

        }

        $lessons = $this->getLessons($chapter->id); */
    }


    /**
     * Handle the Chapter "deleted" event.
     *
     * @param  \App\Models\Chapter  $chapter
     * @return void
     */
    public function deleted(Chapter $chapter)
    {
    }

    public function getLasttCLassOfChapter($chapter_id)
    {
        return Lesson::where('course_id', $chapter_id)->orderBy('position', 'DESC')->first();
    }

    public function getPreviousCHapter($course_id, $position)
    {
        return Lesson::where('course_id', $course_id)->where('position', '<', $position)
            ->orderBy('position', 'DESC')->first();
    }


    public function getLessons($chapter_id)
    {
        return Lesson::where('chapter_id', $chapter_id)->orderBy('position', 'ASC')->get();
    }

    public function reorderLessons($lessons, $newPosition)
    {
        $lessons->each(function (Chapter $chapter) use (&$newPosition) {
            $chapter->position = $newPosition;
            $chapter->save();

            $newPosition = $newPosition + 1;
        });
        return $newPosition;
    }


    /**
     * Handle the Chapter "restored" event.
     *
     * @param  \App\Models\Chapter  $chapter
     * @return void
     */
    public function restored(Chapter $chapter)
    {
        //
    }

    /**
     * Handle the Chapter "force deleted" event.
     *
     * @param  \App\Models\Chapter  $chapter
     * @return void
     */
    public function forceDeleted(Chapter $chapter)
    {
        //
    }
}
