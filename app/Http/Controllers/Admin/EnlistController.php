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
        $enlist_lessons = EnlistLesson::with('lesson', 'enlist', 'statusLesson')->where('enlist_id', $id)->get();
        // dd($enlist_lessons);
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
                $answer = ActivityAnswer::where('enlist_lesson_id', $enlist_lessons->id)->first();
            }else {
                $answer = 'no';
            }
            return view('admin.enlist.evaluarlesson', compact('enlist_lessons', 'user', 'chapter', 'activity', 'statusLesson', 'answer'));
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

    public function delete($id)
    {  
        $enlist = Enlist::where('id', $id)->first();
        // dd($enlist);
        $enlist->delete();
        return redirect()->back()->with('success', 'Enlist deleted succesfully');
        
    }

    public function deleteLesson($id)
    {  
        $enlist_lesson = EnlistLesson::where('id', $id)->first();
        dd($enlist_lesson);
        $enlist_lesson->delete();
        return redirect()->back()->with('success', 'Enlist Lesson deleted succesfully');
        
    }

}
