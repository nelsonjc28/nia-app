<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Enlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    public function getCertificate(Enlist $enlist)
    {
        $certificate = Certificate::where('user_id', Auth::user()->id)
            ->where('enlist_id', $enlist->id)->first();
        return [
            'certificate' => $certificate,
            'course' => $certificate->course,
            'user' => $certificate->user,
        ];
    }

    public function pdfDownload(Enlist $enlist)
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        $certificate = Certificate::where('user_id', Auth::user()->id)
            ->where('enlist_id', $enlist->id)->first();


        $course = $certificate->course;
        $title = $course->title;
        $nameUser = Auth::User()->full_name;
        $date_certificate = date('d-m-Y', strtotime($certificate->created_at));
        $image = public_path('default/firma-coordinador.png');
        date_default_timezone_set("Europe/Madrid");
        setlocale(LC_TIME, "spanish");
        return  Pdf::loadView('admin.certificate.download', compact('title', 'nameUser', 'date_certificate', 'certificate', 'image'))
            ->stream('certificate.pdf');
    }
}
