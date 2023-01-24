<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DownloadFileController extends Controller
{
    public function compressed($file)
    {
        $path = 'courses/lessons/compressed/' . $file;
        $destinationPath = public_path() .'/'. $path;
        /*  $headers = ["Content-Type"=>"application/zip"]; */
        return response()->download($destinationPath /*,$headers */);
    }
}
