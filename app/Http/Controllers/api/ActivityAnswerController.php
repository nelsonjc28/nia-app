<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\EnlistLesson;
use App\Models\ActivityAnswer;
use Illuminate\Notifications\Action;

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
        $enlistLesson->status_lesson_id = self::APROBADO;
        $enlistLesson->save();

        return response()->json($enlistLesson);
    }

    public function saveTest(Request $request, EnlistLesson $enlistLesson)
    {
        $request->validate([
            'response' => 'required',
        ]);
        $activity = ActivityAnswer::create([
            'enlist_lesson_id' => $enlistLesson->id,
            'response' => json_encode($request->response),
        ]);

        $enlistLesson->status_lesson_id = self::SIN_REVISAR;
        $enlistLesson->save();

        return response()->json($enlistLesson);
    }
}
