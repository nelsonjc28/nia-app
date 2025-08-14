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
use App\Models\Certificate;
use App\Models\Lesson;
use App\Models\ActivityNotification;
use App\Models\AnotherFile;
use App\Models\Image;
use App\Models\Compressed;
use App\Models\Pdf;
use App\Models\Response as Questions;
use App\Notifications\InstructorEvaluatedActivity;
use Response;
use App\Notifications\UserAnsweredActivity;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Auth;

class EnlistController extends Controller
{
    protected const STUDENT = 3;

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

        $categories = $categories->groupBy('id')->paginate(20);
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

    public function index($id)
    {
        if (Auth::user()->role_id != 1) {
            $courses = Course::where('user_id', Auth::user()->id)->pluck('id');
        } else {
            $courses = Course::pluck('id');
        }
        $data['certificates'] = Certificate::where('user_id', $id)->get();
        $data['enlists'] = Enlist::where('user_id', $id)->whereIn('course_id', $courses)->get();
        $data['courses'] = [];
        foreach ($data['enlists'] as $key => $enlist) {
            $data['courses'][$key] = Course::where('id', $enlist->course_id)->first();
        }
        $data['chapters'] = [];
        foreach ($data['courses'] as $key => $course) {
            $data['chapters'][] = Chapter::where('course_id', $course['id'])->get();
        }
        $data['lessons'] = [];
        $data['total_lessons'] = [];
        foreach ($data['chapters'] as $key => $courses) {
            foreach ($courses as $key2 => $chapter) {
                $data['lessons'][$key][$key2] = Lesson::where('chapter_id', $chapter['id'])->get();
                $data['total_lessons'][$key][$key2] = count(Lesson::where('chapter_id', $chapter['id'])->get());
            }
        }
        $data['lessons_by_enlist'] = [];
        foreach ($data['total_lessons'] as $total_lesson) {
            $data['lessons_by_enlist'][] = array_sum($total_lesson);
        }
        $data['completed_lessons'] = [];
        $data['total_completed_lessons'] = [];
        foreach ($data['enlists'] as $enlist) {
            $data['completed_lessons'][] = EnlistLesson::where('enlist_id', $enlist->id)->whereIn('status_lesson_id', [1])->get();
            $data['total_completed_lessons'][] = count(EnlistLesson::where('enlist_id', $enlist->id)->get());
        }

        $data['completed_courses'] = [];
        foreach ($data['enlists'] as $key => $enlist) {
            if (count($data['completed_lessons'][$key]) == $data['lessons_by_enlist'][$key]) {
                $data['completed_courses'][] = 1;
            } else {
                $data['completed_courses'][] = 0;
            }
        }

        return view('admin.enlist.index', $data);
    }

    public function show($id)
    {
        $data['enlist_lessons_all'] = EnlistLesson::with('lesson', 'enlist', 'statusLesson', 'activityNotification')->where('enlist_id', $id)->get();

        $data['lessons'] = EnlistLesson::with('lesson', 'enlist', 'statusLesson', 'activityNotification')->where('enlist_id', $id)->get()->map(function ($item) {
            return $item->lesson_id;
        })->toArray();

        $data['lessonsOrder'] = Lesson::whereIn('id', $data['lessons'])->orderBy('position', 'asc')->get();
        $data['enlist_all'] = [];
        foreach ($data['lessonsOrder'] as $lessonOrder) {
            $data['enlist_all'][] = EnlistLesson::with('lesson', 'enlist', 'statusLesson', 'activityNotification')->where('lesson_id', $lessonOrder->id)->where('enlist_id', $id)->first();
        }
        if ($data['enlist_lessons_all']->isNotEmpty()) {
            $data['user'] = User::where('id', $data['enlist_lessons_all'][0]->enlist->user_id)->first();
            $data['course'] = Course::where('id', $data['enlist_lessons_all'][0]->enlist->course_id)->first();
        }
        // dd($data);
        return view('admin.enlist.show', compact('data'));
    }

    public function evaluarEnlistLesson($id)
    {
        $data['enlist_lessons'] = EnlistLesson::with('lesson', 'enlist', 'statusLesson')->where('id', $id)->first();
        $data['user'] = User::where('id', $data['enlist_lessons']->enlist->user_id)->first();
        $data['chapter'] = Chapter::where('id', $data['enlist_lessons']->lesson->chapter_id)->first();
        $data['activity'] = Activity::where('lesson_id', $data['enlist_lessons']->lesson_id)->first();
        $data['statusLesson'] = StatusLesson::all();
        // dd($data['activity']);
        if ($data['activity'] != null) {
            if ($data['activity']->activity_type_id == '1') {
                $data['answer'] =  ActivityAnswer::where('enlist_lesson_id', $data['enlist_lessons']->id)
                    ->where(function ($query) {
                        $query->where('status', 'sent');
                    })->get();
                $data['comments'] = Comment::where('activity_id', $data['activity']->id)->where('user_id', $data['user']->id)->get()->toArray();
                // dd($data['comments']);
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
                // dd($data['enlist_lessons']->pdf);     
                $data['answer'] = 'file';
                $data['comment'] = Comment::where('activity_id', $data['activity']->id)->where('user_id', $data['user']->id)->orderBy('created_at', 'desc')->first();
            }
            return view('admin.enlist.evaluarlesson', $data);
        } else {
            return redirect()->back();
        }
    }

    public function saveEvaluar(Request $request, $id)
    {
        // dd($request);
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
        if ($request->rechazado || $request->aprobado || $request->observacion) {
            $activity_notification = ActivityNotification::create([
                'enlist_lesson_id' => $request->enlist_lesson_id,
                'user_id' => $request->user_id
            ]);
        }

        $enlistLesson = EnlistLesson::where('id', $request->enlist_lesson_id)->first();
        try {
            $evaluationStatus = $request->status ?? null;
            $comment = $request->observacion ?? null;
            $activityName = $enlistLesson->lesson->activity->title ?? 'Actividad';
            Notification::send($enlistLesson->enlist->user, new InstructorEvaluatedActivity($evaluationStatus, $comment, $activityName));
        } catch (\Exception $e) {
        }

        $completed_lessons = EnlistLesson::where('enlist_id', $enlistLesson->enlist->id)->where('status_lesson_id', 1)->count();
        $enlistLessonCount = EnlistLesson::where('enlist_id', $enlistLesson->enlist->id)->count();

        if ($completed_lessons == $enlistLessonCount) {
            $this->certificate($enlistLesson);
        }

        return redirect('/enlists/show/' . $enlistLesson->enlist->id)->with('success', 'Actividad evaluada correctamente');
    }

    public function certificate(EnlistLesson $enlistLesson)
    {

        $haveCertificate = $enlistLesson->enlist->course->includes_certificate;
        $course = $enlistLesson->enlist->course;

        if ($haveCertificate) {
            $userHasCertificate = Certificate::where('enlist_id', $enlistLesson->enlist->id)
                ->where('course_id', $course->id)->count();
            if ($userHasCertificate == 0) {
                Certificate::create([
                    'enlist_id' => $enlistLesson->enlist->id,
                    'course_id' => $course->id,
                    'user_id' => $enlistLesson->enlist->user->id,
                ]);
            }
        }
    }

    public function downloadActivityFile($id)
    {

        $fileImg = Image::where('imageable_type', 'App\Models\EnlistLesson')->where('imageable_id', $id)
            ->orderBy('id', 'DESC')->first();

        $fileComp = Compressed::where('compressedable_type', 'App\Models\EnlistLesson')->where('compressedable_id', $id)
            ->orderBy('id', 'DESC')->first();


        $filePdf = Pdf::where('pdfable_type', 'App\Models\EnlistLesson')->where('pdfable_id', $id)
            ->orderBy('id', 'DESC')->first();

        $fileAnother = AnotherFile::where('another_fileable_type', 'App\Models\EnlistLesson')->where('another_fileable_id', $id)
            ->orderBy('id', 'DESC')->first();

        $coleccionFinal = collect([$fileImg, $fileComp, $filePdf, $fileAnother]);
        $masReciente = $coleccionFinal->filter()->sortByDesc('created_at')->first();

        if (get_class($masReciente) == "App\Models\Image") {
            $filepath = public_path('courses/student_file/' . $masReciente->image);
        }
        if (get_class($masReciente) == "App\Models\Pdf") {

            $filepath = public_path('courses/student_file/' . $masReciente->url);
        }
        if (get_class($masReciente) == "App\Models\Compressed") {

            $filepath = public_path('courses/student_file/' . $masReciente->url);
        }
        if (get_class($masReciente) == "App\Models\AnotherFile") {
            $filepath = public_path('courses/student_file/' . $masReciente->url);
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
