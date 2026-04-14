<?php

namespace App\Support;

use App\Models\Course;
use App\Models\Enlist;

/**
 * Progreso del curso igual que api/MenuController::getCLientProgress (barra en Vue: store.progress).
 */
final class ClientCourseProgress
{
    private const APROBADO_ID = 1;

    public static function percent(Enlist $enlist): int
    {
        $enlist->loadMissing('enlistLessons');
        $totalLessons = $enlist->enlistLessons->count();
        if ($totalLessons === 0) {
            return 0;
        }
        $totalLessonsApproved = $enlist->enlistLessons
            ->where('status_lesson_id', self::APROBADO_ID)
            ->count();

        return $totalLessonsApproved != 0
            ? (int) round(($totalLessonsApproved * 100) / $totalLessons)
            : 0;
    }

    public static function isComplete(Enlist $enlist): bool
    {
        return self::percent($enlist) === 100;
    }

    /**
     * Misma idea que en Vue: include_certificate == 1
     */
    public static function courseIncludesCertificate(?Course $course): bool
    {
        if ($course === null) {
            return false;
        }

        return $course->includes_certificate == 1;
    }
}
