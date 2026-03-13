<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DownloadFileController extends Controller
{
    public function compressed($file)
    {
        $path = 'courses/lessons/compressed/' . $file;
        return Storage::download($path);
    }
}
