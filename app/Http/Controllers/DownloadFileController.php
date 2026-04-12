<?php

namespace App\Http\Controllers;

use App\Support\BackblazeLessonMediaUrl;
use Illuminate\Support\Facades\Storage;

class DownloadFileController extends Controller
{
    public function compressed($file)
    {
        $path = BackblazeLessonMediaUrl::resolveStorageKey('compressed', $file);
        abort_if($path === null, 404);

        return Storage::download($path);
    }
}
