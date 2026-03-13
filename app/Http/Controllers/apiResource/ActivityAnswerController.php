<?php

namespace App\Http\Controllers\apiResource;

use App\Http\Controllers\Controller;
use App\Models\ActivityResponseResource;
use App\Models\Compressed;
use App\Models\EnlistLessonResource;
use App\Models\ExamAttemptResource;
use App\Models\ExamHitResource;
use App\Models\Image;
use App\Models\Pdf;
use App\Models\ResourceActivityAnswer;
use App\Models\ResourceFinalSurvey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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


    public function store(Request $request, EnlistLessonResource $enlistLessonResource)
    {
    }

    public function approvedLesson(EnlistLessonResource $enlistLessonResource)
    {
        $enlistLessonResource->status_lesson_id = self::APROBADO;
        $enlistLessonResource->save();

        return response()->json($enlistLessonResource);
    }

    public function saveTest(Request $request, EnlistLessonResource $enlistLessonResource)
    {
        $request->validate([
            'response' => 'required',
        ]);

        $user_id = $enlistLessonResource->enlistResource->course->user_id;

        $activity = ResourceActivityAnswer::create([
            'enlist_lesson_resource_id' => $enlistLessonResource->id,
            'response' => json_encode($request->response),
        ]);

        $enlistLessonResource->status_lesson_id = self::SIN_REVISAR;
        $enlistLessonResource->save();

        dd($request->all());


        return response()->json($enlistLessonResource);
    }

    public function saveFile(Request $request, EnlistLessonResource $enlistLessonResource)
    {
        $request->validate([
            'file' => 'required',
        ]);
        $fileName = '';
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $user_id = $enlistLessonResource->enlistResource->course->user_id;

            $destinationPath = 'courses/student_file/';
            $fileName = $this->saveStorege($file, $destinationPath);

            $extencion = $file->getClientOriginalExtension();

            if ($extencion == 'zip' || $extencion == 'rar') {
                Compressed::create([
                    'type' => 'Zip',
                    'url' => $fileName,
                    'compressedable_id' => $enlistLessonResource->id,
                    'compressedable_type' => get_class($enlistLessonResource),
                ]);
            } else if ($extencion == 'jpg' || $extencion == 'jpeg' || $extencion == 'png') {
                Image::create([
                    'type' => 'image',
                    'image' => $fileName,
                    'imageable_id' => $enlistLessonResource->id,
                    'imageable_type' => get_class($enlistLessonResource),
                ]);
            } else if ($extencion == 'pdf') {
                Pdf::create([
                    'type' => 'pdf',
                    'url' => $fileName,
                    'pdfable_id' => $enlistLessonResource->id,
                    'pdfable_type' => get_class($enlistLessonResource),
                ]);
            }
        }

        $enlistLessonResource->status_lesson_id = self::SIN_REVISAR;
        $enlistLessonResource->save();

        return response()->json($enlistLessonResource);
    }

    public function saveMultiple(Request $request, EnlistLessonResource $enlistLessonResource)
    {
        $request->validate([
            'response' => 'required',
        ]);

        foreach ($request->response['response'] as $key => $response) {
            $activityResponseCount = ActivityResponseResource::where('enlist_lesson_resource_id', $enlistLessonResource->id)
                ->where('response_id', $response['response_id'])->count();

            if ($activityResponseCount == 0) {
                $activityResponse = ActivityResponseResource::create([
                    'enlist_lesson_resource_id' => $enlistLessonResource->id,
                    'response_id' => $response['response_id'],
                    'selected_option' => $response['val'],
                ]);

                ExamAttemptResource::create([
                    'activity_response_resource_id' => $activityResponse->id,
                    'quantity' => $request->response['attempts'][$key],
                ]);
                ExamHitResource::create([
                    'activity_response_resource_id' => $activityResponse->id,
                    'quantity' => $request->response['hits'][$key],
                ]);
            } else {
                $activityResponse = ActivityResponseResource::where('response_id', $response['response_id'])->first();
                $activityResponse->selected_option = $response['val'];
                $activityResponse->save();

                $examAttempt = ExamAttemptResource::where('activity_response_resource_id', $activityResponse->id)->first();
                $examAttempt->quantity = $examAttempt->quantity + $request->response['attempts'][$key];
                $examAttempt->save();

                $examHit = ExamHitResource::where('activity_response_resource_id', $activityResponse->id)->first();
                $examHit->quantity = $request->response['hits'][$key];
                $examHit->save();
            }

            $enlistLessonResource->status_lesson_id = self::SIN_REVISAR;
            $enlistLessonResource->save();
        }

        /*  try {
            Notification::send($enlistLessonResource->enlist->course->user, new UserAnsweredActivity());
        } catch (\Exception $e) {
        } */
        return response()->json($enlistLessonResource);
        /* $this->notification($courclass, $activityAnswer); */
    }

    public function saveFinalSurvey(Request $request, EnlistLessonResource $enlistLessonResource)
    {
        $request->validate([
            'response' => 'required',
        ]);

        $finalSurvey = ResourceFinalSurvey::create([
            'enlist_resource_id' => $enlistLessonResource->enlist_resource_id,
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

        /*  $this->certificate($request, $enlistLessonResource); */

        $enlistLessonResource->status_lesson_id = self::APROBADO;
        $enlistLessonResource->save();

        return response()->json($enlistLessonResource);
        /* $this->notification($courclass, $activityAnswer); */
    }

    public function certificate(Request $request, EnlistLessonResource $enlistLessonResource)
    {

        $haveCertificate = $enlistLessonResource->enlistResource->course->includes_certificate;
        $course = $enlistLessonResource->enlist->course;

        /*i f ($haveCertificate) {
            Certificate::create([
                'enlist_id' => $enlistLessonResource->enlist->id,
                'course_id' => $course->id,
                'user_id' => Auth::user()->id,
            ]);
        } */
    }

    public function saveStorege($file, $path)
    {
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $path = rtrim($path, '/');
        Storage::putFileAs($path, $file, $fileName);

        return $fileName;
    }
}
