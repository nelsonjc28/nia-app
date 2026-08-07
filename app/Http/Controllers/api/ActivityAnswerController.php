<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\EnlistLesson;
use App\Models\ActivityAnswer;
use App\Models\ActivityNotification;
use App\Models\ActivityResponse;
use App\Models\AnotherFile;
use App\Models\Certificate;
use App\Models\ExamAttempt;
use App\Models\ExamHit;
use App\Models\Compressed;
use App\Models\Image;
use App\Models\Pdf;
use App\Models\FinalSurvey;
use App\Models\User;
use App\Models\Enlist;
use App\Support\ClientCourseProgress;
use App\Support\LessonAccess;
use App\Notifications\UserAnsweredActivity;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ActivityAnswerController extends Controller
{
    protected const APROBADO = 1;
    protected const SIN_REALIZAR = 2;
    protected const SIN_REVISAR = 3;
    protected const RECHAZADO = 4;

    protected const VIDEO = 1;
    protected const IMAGE = 2;
    protected const COMPRESSED = 3;
    protected const PDF = 4;
    protected const ACTIVITY = 5;
    protected const READ = 6;


    public function store(Request $request, EnlistLesson $enlistLesson)
    {
    }

    public function approvedLesson(EnlistLesson $enlistLesson)
    {
        LessonAccess::abortUnlessEnlistLessonAccessible($enlistLesson);

        $enlistLesson->status_lesson_id = self::APROBADO;
        $enlistLesson->save();

        $this->issueCertificateIfEnlistFullyApproved($enlistLesson);

        return response()->json($enlistLesson);
    }

    public function saveTest(Request $request, EnlistLesson $enlistLesson)
    {
        try {
            LessonAccess::abortUnlessEnlistLessonAccessible($enlistLesson);

            $request->validate([
                'response' => 'required',
            ]);

            if ($enlistLesson->status_lesson_id != self::RECHAZADO && $enlistLesson->status_lesson_id != self::SIN_REALIZAR) {
                $activityAnswer = ActivityAnswer::where('enlist_lesson_id', $enlistLesson->id)
                    ->orderBy('created_at', 'DESC')->first();

                if ($activityAnswer === null) {
                    // No existe respuesta previa: crear una nueva en lugar de fallar sobre null.
                    $activityAnswer = ActivityAnswer::create([
                        'enlist_lesson_id' => $enlistLesson->id,
                        'response' => json_encode($request->response),
                    ]);
                } else {
                    $activityAnswer->response = json_encode($request->response);
                    $activityAnswer->save();
                }
            } else {
                ActivityAnswer::create([
                    'enlist_lesson_id' => $enlistLesson->id,
                    'response' => json_encode($request->response),
                ]);
            }

            return response()->json($enlistLesson);
        } catch (\Throwable $e) {
            Log::error('Error al guardar ensayo', [
                'enlist_lesson_id' => $enlistLesson->id ?? null,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['error' => 'No se pudo guardar la respuesta.'], 500);
        }
    }

    public function send(Request $request, EnlistLesson $enlistLesson)
    {
        LessonAccess::abortUnlessEnlistLessonAccessible($enlistLesson);

        $this->saveTest($request, $enlistLesson);

        $user_id = $enlistLesson->enlist->course->user_id;

        if ($enlistLesson->status_lesson_id != self::SIN_REVISAR) {

            $enlistLesson->status_lesson_id = self::SIN_REVISAR;
            $enlistLesson->save();

            ActivityNotification::create([
                'enlist_lesson_id' => $enlistLesson->id,
                'user_id' => $user_id,
            ]);

            $activityAnswer = ActivityAnswer::where('enlist_lesson_id', $enlistLesson->id)
                ->orderBy('created_at', 'DESC')->first();

            $activityAnswer->status = 'sent';
            $activityAnswer->save();

            try {
                $studentName = $enlistLesson->enlist->user->name ?? 'Estudiante';
                $activityName = $enlistLesson->lesson->activity->title ?? 'Actividad';
                Notification::send($enlistLesson->enlist->course->user, new UserAnsweredActivity($studentName, $activityName));
            } catch (\Exception $e) {
            }
        }

        return response()->json($enlistLesson);
    }

    public function saveFile(Request $request, EnlistLesson $enlistLesson)
    {
        LessonAccess::abortUnlessEnlistLessonAccessible($enlistLesson);

        $request->validate([
            'file' => 'required',
        ]);
        $fileName = '';

        if ($request->hasFile('file')) {
            $file = $request->file('file');

            $user_id = $enlistLesson->enlist->course->user_id;

            $destinationPath = 'courses/student_file/';
            $fileName = $this->saveStorege($file, $destinationPath);

            $extencion = $file->getClientOriginalExtension();

            if ($extencion == 'zip' || $extencion == 'ZIP' || $extencion == 'rar' || $extencion == 'RAR') {
                Compressed::create([
                    'type' => 'Zip',
                    'url' => $fileName,
                    'compressedable_id' => $enlistLesson->id,
                    'compressedable_type' => get_class($enlistLesson),
                ]);
            } else if ($extencion == 'jpg' || $extencion == 'JPG' || $extencion == 'jpeg' || $extencion == 'JPEG' || $extencion == 'png' || $extencion == 'PNG') {
                Image::create([
                    'type' => 'image',
                    'image' => $fileName,
                    'imageable_id' => $enlistLesson->id,
                    'imageable_type' => get_class($enlistLesson),
                ]);
            } else if ($extencion == 'pdf' || $extencion == 'PDF') {

                Pdf::create([
                    'type' => 'pdf',
                    'url' => $fileName,
                    'pdfable_id' => $enlistLesson->id,
                    'pdfable_type' => get_class($enlistLesson),
                ]);
            } else {
                AnotherFile::create([
                    'url' => $fileName,
                    'another_fileable_id' => $enlistLesson->id,
                    'another_fileable_type' => get_class($enlistLesson),
                ]);
            }
        }

        return response()->json($enlistLesson);
    }

    public function sendFile(Request $request, EnlistLesson $enlistLesson)
    {
        LessonAccess::abortUnlessEnlistLessonAccessible($enlistLesson);

        $user_id = $enlistLesson->enlist->course->user_id;

        $fileName = '';
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $destinationPath = 'courses/student_file/';
            $fileName = $this->saveStorege($file, $destinationPath);

            $extencion = $file->getClientOriginalExtension();

            if ($extencion == 'zip' || $extencion == 'ZIP' || $extencion == 'rar' || $extencion == 'RAR') {
                Compressed::create([
                    'type' => 'Zip',
                    'url' => $fileName,
                    'compressedable_id' => $enlistLesson->id,
                    'compressedable_type' => get_class($enlistLesson),
                ]);
            } else if ($extencion == 'jpg' || $extencion == 'JPG' || $extencion == 'jpeg' || $extencion == 'JPEG' || $extencion == 'png' || $extencion == 'PNG') {
                Image::create([
                    'type' => 'image',
                    'image' => $fileName,
                    'imageable_id' => $enlistLesson->id,
                    'imageable_type' => get_class($enlistLesson),
                ]);
            } else if ($extencion == 'pdf' || $extencion == 'PDF') {

                Pdf::create([
                    'type' => 'pdf',
                    'url' => $fileName,
                    'pdfable_id' => $enlistLesson->id,
                    'pdfable_type' => get_class($enlistLesson),
                ]);
            } else {
                AnotherFile::create([
                    'url' => $fileName,
                    'another_fileable_id' => $enlistLesson->id,
                    'another_fileable_type' => get_class($enlistLesson),
                ]);
            }
        }

        $enlistLesson->status_lesson_id = self::SIN_REVISAR;
        $enlistLesson->save();

        ActivityNotification::create([
            'enlist_lesson_id' => $enlistLesson->id,
            'user_id' => $user_id,
        ]);

        try {
            Notification::send($enlistLesson->enlist->course->user, new UserAnsweredActivity());
        } catch (\Exception $e) {
        }

        return response()->json($enlistLesson);
    }

    public function saveMultiple(Request $request, EnlistLesson $enlistLesson)
    {
        LessonAccess::abortUnlessEnlistLessonAccessible($enlistLesson);

        $request->validate([
            'response' => 'required',
        ]);

        $user_id = $enlistLesson->enlist->course->user_id;

        foreach ($request->response['response'] as $key => $response) {
            $activityResponseCount = ActivityResponse::where('enlist_lesson_id', $enlistLesson->id)
                ->where('response_id', $response['response_id'])->count();

            if ($activityResponseCount == 0) {
                $activityResponse = ActivityResponse::create([
                    'enlist_lesson_id' => $enlistLesson->id,
                    'response_id' => $response['response_id'],
                    'selected_option' => $response['val'],
                ]);
                ExamAttempt::create([
                    'enlist_lesson_id' => $enlistLesson->id,
                    'activity_response_id' => $activityResponse->id,
                    'quantity' => $request->response['attempts'][$key],
                ]);
                ExamHit::create([
                    'enlist_lesson_id' => $enlistLesson->id,
                    'activity_response_id' => $activityResponse->id,
                    'quantity' => $request->response['hits'][$key],
                ]);
            } else {
                $activityResponse = ActivityResponse::where('response_id', $response['response_id'])
                    ->where('enlist_lesson_id', $enlistLesson->id)->first();

                $activityResponse->selected_option = $response['val'];
                $activityResponse->save();

                $examAttempt = ExamAttempt::where('activity_response_id', $activityResponse->id)->first();
                if ($examAttempt != null) {
                    $examAttempt->quantity = $examAttempt->quantity + $request->response['attempts'][$key];
                    $examAttempt->save();
                } else {
                    ExamAttempt::create([
                        'enlist_lesson_id' => $enlistLesson->id,
                        'activity_response_id' => $activityResponse->id,
                        'quantity' => $request->response['attempts'][$key],
                    ]);
                }


                $examHit = ExamHit::where('activity_response_id', $activityResponse->id)->first();
                if ($examHit != null) {
                    $examHit->quantity = $request->response['hits'][$key];
                    $examHit->save();
                } else {

                    ExamHit::create([
                        'enlist_lesson_id' => $enlistLesson->id,
                        'activity_response_id' => $activityResponse->id,
                        'quantity' => $request->response['hits'][$key],
                    ]);
                }
            }


            $enlistLesson->status_lesson_id = self::SIN_REVISAR;
            $enlistLesson->save();
        }

        ActivityNotification::create([
            'enlist_lesson_id' => $enlistLesson->id,
            'user_id' => $user_id,
        ]);

        try {
            $studentName = $enlistLesson->enlist->user->name ?? 'Estudiante';
            $activityName = $enlistLesson->lesson->activity->title ?? 'Actividad';
            Notification::send($enlistLesson->enlist->course->user, new UserAnsweredActivity($studentName, $activityName));
        } catch (\Exception $e) {
        }
        return response()->json($enlistLesson);
        /* $this->notification($courclass, $activityAnswer); */
    }

    public function saveFinalSurvey(Request $request, EnlistLesson $enlistLesson)
    {
        LessonAccess::abortUnlessEnlistLessonAccessible($enlistLesson);

        $request->validate([
            'response' => 'required',
        ]);

        $finalSurvey = FinalSurvey::create([
            'enlist_id' => $enlistLesson->enlist_id,
            'q1' => $request->response['q1'],
            'q2' => $request->response['q2'],
            'q3' => $request->response['q3'],
            'q3_explanation' => $request->response['q3_explanation'],
            'q4' => $request->response['q4'],
            'q4_explanation' => $request->response['q4_explanation'],
            'q5' => $request->response['q5'],
            'q5_explanation' => $request->response['q5_explanation'],
            'q6' => $request->response['q6'],
            'q6_explanation' => $request->response['q6_explanation'],
            'q7' => $request->response['q7'],
            'q7_explanation' => $request->response['q7_explanation'],
            'q8' => $request->response['q8'],
            'q8_explanation' => $request->response['q8_explanation'],
            'q9' => $request->response['q9'],
            'q9_explanation' => $request->response['q9_explanation'],
            'q10' => $request->response['q10'],
            'q10' => $request->response['q10'],
        ]);

        $enlistLesson->status_lesson_id = self::APROBADO;
        $enlistLesson->save();

        $this->issueCertificateIfEnlistFullyApproved($enlistLesson);

        return response()->json($enlistLesson);
        /* $this->notification($courclass, $activityAnswer); */
    }

    /**
     * Tras aprobar una lección: si store.progress sería 100% (ClientCourseProgress) y el curso incluye certificado, crear registro.
     */
    protected function issueCertificateIfEnlistFullyApproved(EnlistLesson $enlistLesson): void
    {
        $enlist = Enlist::with('enlistLessons', 'course')->find($enlistLesson->enlist_id);
        if ($enlist === null) {
            return;
        }
        if (! ClientCourseProgress::courseIncludesCertificate($enlist->course)) {
            return;
        }
        if (! ClientCourseProgress::isComplete($enlist)) {
            return;
        }

        Certificate::firstOrCreate(
            [
                'enlist_id' => $enlist->id,
                'course_id' => $enlist->course->id,
                'user_id' => $enlist->user_id,
            ],
        );
    }

    public function saveStorege($file, $path)
    {
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $path = rtrim($path, '/');
        Storage::putFileAs($path, $file, $fileName);

        return $fileName;
    }
}
