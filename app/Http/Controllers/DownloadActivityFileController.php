<?php

namespace App\Http\Controllers;

use App\Models\EnlistLesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Descarga del archivo subido por el estudiante en una actividad.
 * Pueden descargar: el propio estudiante o el profesor/instructor del curso (admin).
 */
class DownloadActivityFileController extends Controller
{
    public function __invoke(EnlistLesson $enlistLesson): StreamedResponse
    {
        $this->authorizeDownload($enlistLesson);

        $resolved = $enlistLesson->latestStudentActivityFile();
        if ($resolved === null) {
            abort(404, 'No hay archivo para esta actividad.');
        }

        return Storage::download($resolved['key'], $resolved['download_name']);
    }

    /**
     * URL firmada hacia B2/S3 (descarga directa en el navegador).
     */
    public function direct(EnlistLesson $enlistLesson): RedirectResponse|StreamedResponse
    {
        $this->authorizeDownload($enlistLesson);

        $resolved = $enlistLesson->latestStudentActivityFile();
        if ($resolved === null) {
            abort(404, 'No hay archivo para esta actividad.');
        }

        try {
            $safeName = str_replace(["\r", "\n", '"'], '', $resolved['download_name']);
            $url = Storage::temporaryUrl($resolved['key'], now()->addMinutes(30), [
                'ResponseContentDisposition' => 'attachment; filename="'.$safeName.'"',
            ]);

            return redirect()->away($url);
        } catch (\Throwable) {
            return Storage::download($resolved['key'], $resolved['download_name']);
        }
    }

    private function authorizeDownload(EnlistLesson $enlistLesson): void
    {
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }

        $enlist = $enlistLesson->enlist;
        $isStudent = $enlist->user_id == $user->id;
        $isInstructor = $enlist->course && $enlist->course->user_id == $user->id;
        $isAdmin = in_array(strtolower(optional($user->role)->name ?? ''), ['admin', 'administrator']);

        if (!$isStudent && !$isInstructor && !$isAdmin) {
            abort(403);
        }
    }
}
