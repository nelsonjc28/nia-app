<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enlist;
use App\Models\EnlistLesson;
use App\Models\Course;
use App\Models\User;
use App\Models\Chapter;
use App\Models\Activity;
use App\Models\StatusLesson;
use App\Models\Comment;
use App\Models\ActivityAnswer;
use App\Models\ActivityResponse;
use App\Models\ActivityNotification;
use App\Models\Image;
use App\Models\Compressed;
use App\Models\Pdf;
use App\Models\Response as Questions;
use Response;
use Illuminate\Support\Facades\Auth;

class EnlistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function data($query = null)
    {

        $categories = Enlist::query()/* where('role_id', self::INSTRUCTOR) */;
        if ($query) {
            $categories = $categories->where('name', 'LIKE', '%' . $query . '%');
        }

        $categories = $categories->groupBy('id')->paginate(12);
        // return response()->json($categories);

        return response()->json([
            view('admin.enlist.section.tcontent', compact('categories'))->render(),
            view('admin.enlist.section.pagination', compact('categories'))->render(),
        ]);
    }

    public function getCategories(Request $request)
    {
        $categoriesQuery = Category::query();
        if ($request->term) {
            $categoriesQuery->where('name', 'LIKE', '%' . $request->term . '%');
        }
        $categories = $categoriesQuery->get()->map(function ($category) {
            return ['id' => $category->id, 'text' => $category->name];
        });

        return response()->json($categories);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        if (Auth::user()->role_id == 1) {
            $enlists = Enlist::with('state', 'user')->get();
            $courses = [];
            foreach ($enlists as $key => $enlist) {
                $courses[$key] = Course::where('id', $enlist->course_id)->first();
            }
        } else {
            $enlists = Enlist::join('courses', 'enlists.course_id', '=', 'courses.id')
                ->select([
                    'enlists.id',
                    'enlists.state_id',
                    'enlists.course_id',
                    'enlists.user_id',
                    'courses.user_id as course_user_id',
                ])
                ->where('courses.user_id', Auth::user()->id)
                ->with('state', 'user')->get();

            $courses = [];
            foreach ($enlists as $key => $enlist) {
                $courses[$key] = Course::where('id', $enlist->course_id)->first();
            }
        }

         
        return view('admin.enlist.index', compact('enlists', 'courses'));
    }

    public function show($id)
    {
        $enlist_lessons_all = EnlistLesson::with('lesson', 'enlist', 'statusLesson', 'activityNotification')->where('enlist_id', $id)->get();

        $enlist_lessons = [];
        foreach ($enlist_lessons_all as $key => $value) {
            if ($value->activityNotification->isNotEmpty()) {
                $enlist_lessons[] = $value;
            }
        }
        // dd($enlist_lessons_all);
        return view('admin.enlist.show', compact('enlist_lessons'));
    }

    public function evaluarEnlistLesson($id)
    {
        $data['enlist_lessons'] = EnlistLesson::with('lesson', 'enlist', 'statusLesson')->where('id', $id)->first();
        $data['user'] = User::where('id', $data['enlist_lessons']->enlist->user_id)->first();
        $data['chapter'] = Chapter::where('id', $data['enlist_lessons']->lesson->chapter_id)->first();
        $data['activity'] = Activity::where('lesson_id', $data['enlist_lessons']->lesson_id)->first();
        $data['statusLesson'] = StatusLesson::all();
        if ($data['activity'] != null) {
            if ($data['activity']->activity_type_id == '1') {
                $data['answer'] = ActivityAnswer::where('enlist_lesson_id', $data['enlist_lessons']->id)->get();
                $data['comments'] = Comment::where('activity_id', $data['activity']->id)->where('user_id', $data['user']->id)->get()->toArray();
            }
            if ($data['activity']->activity_type_id == '2') {
                $data['answer'] = 'seleccion';
                $data['questions'] = Questions::where('activity_id', $data['activity']->id)->get();
                $data['comment'] = Comment::where('activity_id', $data['activity']->id)->where('user_id', $data['user']->id)->orderBy('created_at', 'desc')->first();
                $data['responses'] = [];
                $data['correct_responses'] = [];
                foreach ($data['questions'] as $question) {
                    $data['responses'][] = ActivityResponse::where('enlist_lesson_id', $data['enlist_lessons']->id)->where('response_id', $question->id)->first();
                    if ($question->response_type_id == '1') {
                        $data['correct_responses'][] = $question->option_a;
                    }
                    if ($question->response_type_id == '2') {
                        $data['correct_responses'][] = $question->option_b;
                    }
                    if ($question->response_type_id == '3') {
                        $data['correct_responses'][] = $question->option_c;
                    }
                    if ($question->response_type_id == '4') {
                        $data['correct_responses'][] = $question->option_d;
                    }
                }
            }
            if ($data['activity']->activity_type_id == '3') {
                $data['answer'] = 'file';
                $data['comment'] = Comment::where('activity_id', $data['activity']->id)->where('user_id', $data['user']->id)->orderBy('created_at', 'desc')->first();
            }
            return view('admin.enlist.evaluarlesson', $data);
        } else {
            return redirect('/enlists');
        }
    }

    public function saveEvaluar(Request $request, $id)
    {
        // dd($request, $id);
        if ($request->observacion) {
            $activity = Activity::where('id', $id)->first();
            $comment = Comment::create([
                'mensaje' => $request->observacion,
                'activity_id' => $id,
                'activity_type_id' => $activity->activity_type_id,
                'user_id' => $request->user_id
            ]);
        }
        if ($request->status) {
            $enlist_lesson = EnlistLesson::where('id', $request->enlist_lesson_id)->first();
            $enlist_lesson->update([
                'status_lesson_id' => $request->status
            ]);
        }
        if ($request->status || $request->observacion) {
            $activity_notification = ActivityNotification::create([
                'enlist_lesson_id' => $request->enlist_lesson_id,
                'user_id' => $request->user_id
            ]);
        }
        return redirect('/enlists-lesson/evaluar/' . $request->enlist_lesson_id)->withMessage('Evaluación realizada');
    }

    public function downloadActivityFile($id)
    {
        $file = Image::where('imageable_type', 'App\Models\EnlistLesson')->where('imageable_id', $id)->first();
        if ($file != null) {
            $filepath = public_path('courses/student_file/' . $file->image);
        }
        if ($file == null) {
            $file = Compressed::where('compressedable_type', 'App\Models\EnlistLesson')->where('compressedable_id', $id)->first();
            if ($file != null) {
                $filepath = public_path('courses/student_file/' . $file->url);
            }
        }
        if ($file == null) {
            $file = Pdf::where('pdfable_type', 'App\Models\EnlistLesson')->where('pdfable_id', $id)->first();
            if ($file != null) {
                $filepath = public_path('courses/student_file/' . $file->url);
            }
        }
        return Response::download($filepath);
    }

    public function delete($id)
    {
        $enlist = Enlist::where('id', $id)->first();
        $enlist->delete();
        return redirect()->back()->with('success', 'Enlist deleted succesfully');
    }

    public function deleteLesson($id)
    {
        $enlist_lesson = EnlistLesson::where('id', $id)->first();
        $enlist_lesson->delete();
        return redirect()->back()->with('success', 'Enlist Lesson deleted succesfully');
    }
}
