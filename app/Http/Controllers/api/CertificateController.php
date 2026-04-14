<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Enlist;
use App\Models\EnlistLesson;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    private const APROBADO = 1;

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
                    'message' => 'User not authenticated',
                ], 401);
            }

            if ((int) $enlist->user_id !== (int) $user->id) {
                return response()->json([
                    'certificate' => null,
                    'course' => null,
                    'user' => null,
                    'urlDownload' => null,
                    'message' => 'Forbidden: enrollment does not belong to the authenticated user',
                ], 403);
            }

            $anyCertificate = Certificate::where('enlist_id', $enlist->id)->exists();

            $certificate = Certificate::with(['user', 'course'])
                ->where('user_id', $enlist->user_id)
                ->where('enlist_id', $enlist->id)
                ->first();

            if (!$certificate) {
                $certificate = $this->ensureCertificateIfEligible($enlist);
                if ($certificate) {
                    $certificate->load(['user', 'course']);
                }
            }

            if (!$certificate) {
                $course = $enlist->course;
                $includesCertificate = $course && filter_var($course->includes_certificate, FILTER_VALIDATE_BOOLEAN);
                $completed_lessons = EnlistLesson::where('enlist_id', $enlist->id)
                    ->where('status_lesson_id', self::APROBADO)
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
                        'all_lessons_completed' => $this->enlistLessonsFullyApproved($enlist),
                    ],
                ], 404);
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

            $authUser = Auth::user();
            if (!$authUser || (int) $enlist->user_id !== (int) $authUser->id) {
                return response()->json(['message' => 'Forbidden'], 403);
            }

            $certificate = Certificate::with(['user', 'course'])
                ->where('user_id', $enlist->user_id)
                ->where('enlist_id', $enlist->id)
                ->first();

            if (!$certificate) {
                $certificate = $this->ensureCertificateIfEligible($enlist);
                if ($certificate) {
                    $certificate->load(['user', 'course']);
                }
            }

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

    /**
     * 100% del curso = todas las filas enlist_lessons del enlist en estado APROBADO (igual que MenuController / admin).
     */
    private function enlistLessonsFullyApproved(Enlist $enlist): bool
    {
        $total = EnlistLesson::where('enlist_id', $enlist->id)->count();
        if ($total === 0) {
            return false;
        }
        $approved = EnlistLesson::where('enlist_id', $enlist->id)
            ->where('status_lesson_id', self::APROBADO)
            ->count();

        return $approved === $total;
    }

    /**
     * Crea el registro en certificates si el curso lo permite y el progreso está al 100%.
     */
    private function ensureCertificateIfEligible(Enlist $enlist): ?Certificate
    {
        $enlist->loadMissing('course');
        $course = $enlist->course;
        if (!$course || ! filter_var($course->includes_certificate, FILTER_VALIDATE_BOOLEAN)) {
            return null;
        }
        if (! $this->enlistLessonsFullyApproved($enlist)) {
            return null;
        }

        return Certificate::firstOrCreate(
            [
                'enlist_id' => $enlist->id,
                'course_id' => $course->id,
                'user_id' => $enlist->user_id,
            ],
        );
    }
}
