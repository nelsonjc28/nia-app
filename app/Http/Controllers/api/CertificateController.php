<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Enlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    public function getCertificate(Enlist $enlist)
    {
        try {
            $certificate = Certificate::with(['user', 'course'])
                ->where('user_id', Auth::user()->id)
                ->where('enlist_id', $enlist->id)
                ->first();
            
            if (!$certificate) {
                return response()->json([
                    'certificate' => null,
                    'course' => null,
                    'user' => null,
                    'message' => 'Certificate not found'
                ], 404);
            }

            return response()->json([
                'certificate' => $certificate,
                'course' => $certificate->course,
                'user' => $certificate->user,
            ]);
        } catch (\Exception $e) {
            Log::error('Certificate retrieval error: ' . $e->getMessage());
            return response()->json([
                'certificate' => null,
                'course' => null,
                'user' => null,
                'message' => 'Error retrieving certificate',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function pdfDownload(Enlist $enlist)
    {
        try {
            set_time_limit(0);
            ini_set('memory_limit', '-1');
            
            $certificate = Certificate::with(['user', 'course'])
                ->where('user_id', Auth::user()->id)
                ->where('enlist_id', $enlist->id)
                ->first();

            if (!$certificate) {
                return response()->json(['message' => 'Certificate not found'], 404);
            }

            $course = $certificate->course;
            $title = $course->title;
            $nameUser = $certificate->user->full_name;
            $date_certificate = date('d-m-Y', strtotime($certificate->created_at));
            $image = public_path('default/firma-coordinador.png');
            date_default_timezone_set("Europe/Madrid");
            setlocale(LC_TIME, "spanish");
            
            return Pdf::loadView('admin.certificate.download', compact('title', 'nameUser', 'date_certificate', 'certificate', 'image'))
                ->setPaper('a4', 'landscape')
                ->stream('certificate.pdf');
        } catch (\Exception $e) {
            Log::error('Certificate PDF generation error: ' . $e->getMessage());
            return response()->json(['message' => 'Error generating certificate PDF', 'error' => $e->getMessage()], 500);
        }
    }
}
