<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Excel\FinalSurveyExcel;
use App\Excel\GenerateMultipleChoiceExcel;
use App\Models\Course;
use App\Models\FinalSurvey;
use App\Models\Enlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class FinalSurveyController extends Controller
{
    public function data($course_id)
    {

        $finalSurveys = FinalSurvey::join('enlists', function ($join) {
            $join->on('final_surveys.enlist_id', '=', 'enlists.id');
        })->join('courses', function ($join) {
            $join->on('enlists.course_id', '=', 'courses.id');
        })->join('users', function ($join) use ($course_id) {
            $join->on('enlists.user_id', '=', 'users.id');
            if ($course_id != 0) {
                $join->where('enlists.course_id', $course_id);
            }
        })->select([
            'final_surveys.id',
            'enlists.id as enlist_id',
            'enlists.user_id',
            'enlists.course_id',
            'users.id as user_id',
            'users.name',
            'users.last_name',
            'courses.id as course_id',
            'courses.title',
            DB::raw("JSON_UNQUOTE (json_extract(courses.title,'$.es')) as title")
        ])->get();
        return response()->json($finalSurveys);
    }

    public function index()
    {
        $courses = Course::where('state_id', 1)->pluck('title', 'id');
        return view('admin.finalSurvey.index', compact('courses'));
    }

    public function create(Order $order)
    {
        return view('front.finalSurvey.create', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        $request->validate([
            'q1' => 'required|string',
            'q2' => 'required|integer',
            'q3' => 'required|integer',
            'q3_explanation' => 'required|string',
            'q4' => 'required|integer',
            'q4_explanation' => 'required|string',
            'q5' => 'required|integer',
            'q5_explanation' => 'required|string',
            'q6' => 'required|integer',
            'q6_explanation' => 'required|string',
            'q7' => 'required|integer',
            'q7_explanation' => 'required|string',
            'q8' => 'required|integer',
            'q8_explanation' => 'required|string',
            'q9' => 'required|integer',
            'q9_explanation' => 'required|string',
            'q10' => 'required|string',
        ]);

        FinalSurvey::create([
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'course_id' => $order->course_id,
            'q1' => $request->q1,
            'q2' => $request->q2,
            'q3' => $request->q3,
            'q3_explanation' => $request->q3_explanation,
            'q4' => $request->q4,
            'q4_explanation' => $request->q4_explanation,
            'q5' => $request->q5,
            'q5_explanation' => $request->q5_explanation,
            'q6' => $request->q6,
            'q6_explanation' => $request->q6_explanation,
            'q7' => $request->q7,
            'q7_explanation' => $request->q7_explanation,
            'q8' => $request->q8,
            'q8_explanation' => $request->q8_explanation,
            'q9' => $request->q9,
            'q9_explanation' => $request->q9_explanation,
            'q10' => $request->q10,
        ]);


        return redirect()->route('coursetentpage', $order->course_id);
    }

    public function generateExcel(Request $request)
    {
        return (new FinalSurveyExcel($request->course_id))->generate();
    }
    public function generateMultipleChoiceExcel(Request $request)
    {
        return (new GenerateMultipleChoiceExcel($request->course_id))->generate();
    }

    public function show(Enlist $enlist)
    {
        $finalSurvey = FinalSurvey::where('enlist_id', $enlist->id)->first();
        return view('admin.finalSurvey.create', compact('enlist', 'finalSurvey'));
    }
}
