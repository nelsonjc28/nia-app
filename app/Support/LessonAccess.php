<?php

namespace App\Support;

use App\Models\Enlist;
use App\Models\EnlistLesson;

/**
 * Validación de acceso a inscripciones y lecciones de curso (prevención IDOR).
 *
 * Reglas:
 * - Admin (1) y Fotógrafo (4): acceso total.
 * - Instructor (2): acceso si es el dueño del curso (course.user_id).
 * - Estudiante (3) o cualquier otro: acceso solo a sus propias inscripciones (enlist.user_id).
 */
final class LessonAccess
{
    public const ADMIN = 1;
    public const INSTRUCTOR = 2;
    public const STUDENT = 3;
    public const PHOTOGRAPHER = 4;

    public static function userCanAccessEnlist(Enlist $enlist): bool
    {
        $user = auth()->user();
        if ($user === null) {
            return false;
        }

        $roleId = $user->role_id;

        // Admin y Fotógrafo acceden a todo.
        if ($roleId == self::ADMIN || $roleId == self::PHOTOGRAPHER) {
            return true;
        }

        // El estudiante solo accede a sus propias inscripciones.
        if ($enlist->user_id == $user->id) {
            return true;
        }

        // El instructor accede a inscripciones de cursos que le pertenecen.
        if ($roleId == self::INSTRUCTOR) {
            $courseOwnerId = $enlist->course()->value('user_id');
            return $courseOwnerId == $user->id;
        }

        return false;
    }

    public static function userCanAccessEnlistLesson(EnlistLesson $enlistLesson): bool
    {
        $enlist = $enlistLesson->enlist;
        if ($enlist === null) {
            return false;
        }

        return self::userCanAccessEnlist($enlist);
    }

    public static function abortUnlessEnlistAccessible(Enlist $enlist): void
    {
        abort_unless(
            self::userCanAccessEnlist($enlist),
            403,
            'No tienes permiso para acceder a esta inscripción.'
        );
    }

    public static function abortUnlessEnlistLessonAccessible(EnlistLesson $enlistLesson): void
    {
        abort_unless(
            self::userCanAccessEnlistLesson($enlistLesson),
            403,
            'No tienes permiso para acceder a esta lección.'
        );
    }
}