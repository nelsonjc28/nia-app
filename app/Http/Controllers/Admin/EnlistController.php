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
use App\Models\ActivityNotification;
use App\Models\Image;
use App\Models\Compressed;
use App\Models\Pdf;
use App\Models\Response as Questions;
use Response;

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
        
        $enlists = Enlist::with('state', 'user')->get();
        $courses = []; 
        foreach ($enlists as $key => $enlist) {
        $courses[$key] = Course::where('id', $enlist->course_id)->first();
        }
        // dd($enlists);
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
        $enlist_lessons = EnlistLesson::with('lesson', 'enlist', 'statusLesson')->where('id', $id)->first();
        $user = User::where('id', $enlist_lessons->enlist->user_id)->first();
        $chapter = Chapter::where('id', $enlist_lessons->lesson->chapter_id)->first();
        $activity = Activity::where('lesson_id', $enlist_lessons->lesson_id)->first();
        $statusLesson = StatusLesson::all();
        if ($activity != null) {
            if ($activity->activity_type_id == '1') {
                $answer = ActivityAnswer::where('enlist_lesson_id', $enlist_lessons->id)->get();
                $comments = Comment::where('activity_id', $activity->id)->where('user_id', $user->id)->get()->toArray();
            }
            if ($activity->activity_type_id == '2') {
                $answer = 'seleccion';
                $comments = [];
                $responses = Questions::where('activity_id', $activity->id)->first();
            }
            if ($activity->activity_type_id == '3') {
                $answer = 'file';
                $comments = [];

            }
            // dd($responses);
            return view('admin.enlist.evaluarlesson', compact('enlist_lessons', 'user', 'chapter', 'activity', 'statusLesson', 'answer', 'comments', 'responses'));
        }else {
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
