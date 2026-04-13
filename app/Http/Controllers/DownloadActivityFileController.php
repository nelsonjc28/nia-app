<?php

namespace App\Http\Controllers;

use App\Models\EnlistLesson;
use App\Models\AnotherFile;
use App\Models\Image;
use App\Models\Compressed;
use App\Models\Pdf;
use App\Support\BackblazeLessonMediaUrl;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Descarga del archivo subido por el estudiante en una actividad.
 * Pueden descargar: el propio estudiante o el profesor/instructor del curso (admin).
 */
class DownloadActivityFileController extends Controller
{
    public function __invoke(EnlistLesson $enlistLesson)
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

        $fileImg = Image::where('imageable_type', EnlistLesson::class)
            ->where('imageable_id', $enlistLesson->id)
            ->orderBy('id', 'DESC')->first();

        $fileComp = Compressed::where('compressedable_type', EnlistLesson::class)
            ->where('compressedable_id', $enlistLesson->id)
            ->orderBy('id', 'DESC')->first();

        $filePdf = Pdf::where('pdfable_type', EnlistLesson::class)
            ->where('pdfable_id', $enlistLesson->id)
            ->orderBy('id', 'DESC')->first();

        $fileAnother = AnotherFile::where('another_fileable_type', EnlistLesson::class)
            ->where('another_fileable_id', $enlistLesson->id)
            ->orderBy('id', 'DESC')->first();

        $coleccionFinal = collect([$fileImg, $fileComp, $filePdf, $fileAnother]);
        $masReciente = $coleccionFinal->filter()->sortByDesc('created_at')->first();

        if (!$masReciente) {
            abort(404, 'No hay archivo para esta actividad.');
        }

        $fileName = null;
        if ($masReciente instanceof Image) {
            $fileName = $masReciente->image;
        } elseif ($masReciente instanceof Pdf) {
            $fileName = $masReciente->url;
        } elseif ($masReciente instanceof Compressed) {
            $fileName = $masReciente->url;
        } elseif ($masReciente instanceof AnotherFile) {
            $fileName = $masReciente->url;
        } else {
            abort(404);
        }

        $storagePath = BackblazeLessonMediaUrl::resolveStudentActivityFileKey($fileName);
        if ($storagePath === null) {
            abort(404, 'El archivo no existe en el almacenamiento.');
        }

        return Storage::download($storagePath, basename($fileName));
    }
}
