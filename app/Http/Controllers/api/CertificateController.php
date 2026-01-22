<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Enlist;
use App\Models\EnlistLesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    public function getCertificate(Enlist $enlist)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'certificate' => null,
                    'course' => null,
                    'user' => null,
                    'urlDownload' => null,
                    'message' => 'User not authenticated'
                ], 401);
            }

            // Verificar si existe algún certificado para este enlist (sin filtrar por usuario)
            $anyCertificate = Certificate::where('enlist_id', $enlist->id)->exists();
            
            // Buscar el certificado del usuario actual
            $certificate = Certificate::with(['user', 'course'])
                ->where('user_id', $user->id)
                ->where('enlist_id', $enlist->id)
                ->first();
            
            if (!$certificate) {
                // Verificar si el curso incluye certificado
                $course = $enlist->course ?? null;
                $includesCertificate = $course ? $course->includes_certificate : false;
                
                // Si el curso incluye certificado, verificar si todas las lecciones están completadas
                if ($includesCertificate) {
                    $completed_lessons = EnlistLesson::where('enlist_id', $enlist->id)
                        ->where('status_lesson_id', 1) // APROBADO
                        ->count();
                    $total_lessons = EnlistLesson::where('enlist_id', $enlist->id)->count();
                    
                    // Si todas las lecciones están aprobadas, crear el certificado automáticamente
                    if ($completed_lessons == $total_lessons && $total_lessons > 0) {
                        // Verificar si ya existe un certificado para evitar duplicados
                        $existingCertificate = Certificate::where('enlist_id', $enlist->id)
                            ->where('course_id', $course->id)
                            ->where('user_id', $user->id)
                            ->first();
                            
                        if (!$existingCertificate) {
                            $certificate = Certificate::create([
                                'enlist_id' => $enlist->id,
                                'course_id' => $course->id,
                                'user_id' => $user->id,
                            ]);
                            
                            // Recargar con relaciones
                            $certificate = Certificate::with(['user', 'course'])
                                ->where('id', $certificate->id)
                                ->first();
                        } else {
                            $certificate = Certificate::with(['user', 'course'])
                                ->where('id', $existingCertificate->id)
                                ->first();
                        }
                    }
                }
                
                // Si aún no hay certificado después de intentar crearlo
                if (!$certificate) {
                    $completed_lessons = EnlistLesson::where('enlist_id', $enlist->id)
                        ->where('status_lesson_id', 1)
                        ->count();
                    $total_lessons = EnlistLesson::where('enlist_id', $enlist->id)->count();
                    
                    return response()->json([
                        'certificate' => null,
                        'course' => null,
                        'user' => null,
                        'urlDownload' => null,
                        'message' => 'Certificate not found',
                        'debug' => [
                            'user_id' => $user->id,
                            'enlist_id' => $enlist->id,
                            'course_includes_certificate' => $includesCertificate,
                            'any_certificate_exists' => $anyCertificate,
                            'completed_lessons' => $completed_lessons,
                            'total_lessons' => $total_lessons,
                            'all_lessons_completed' => $completed_lessons == $total_lessons && $total_lessons > 0
                        ]
                    ], 404);
                }
            }

            $urlDownload = url("/certificate/download/{$enlist->id}");

            return response()->json([
                'certificate' => $certificate,
                'course' => $certificate->course,
                'user' => $certificate->user,
                'urlDownload' => $urlDownload,
            ]);
        } catch (\Exception $e) {
            Log::error('Certificate retrieval error: ' . $e->getMessage());
            return response()->json([
                'certificate' => null,
                'course' => null,
                'user' => null,
                'urlDownload' => null,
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
