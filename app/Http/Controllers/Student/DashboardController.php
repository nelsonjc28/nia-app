<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Enlist;
use App\Models\Lesson;
use App\Models\Certificate;
use App\Models\EnlistLesson;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($certificados = false)
    {
        if ($certificados != false) {
            $data['tabla_certificados'] = 'Yes';
        } else {
            $data['tabla_certificados'] = 'No';
        }
        $user = Auth::User();
        $data['certificates'] = Certificate::where('user_id', $user->id)->get();
        // dd($data['certificates'][0]);
        $data['enlists'] = Enlist::where('user_id', $user->id)->get();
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
            $data['lessons_by_enlist'][] = array_sum($total_lesson) - 1;
        }
        $data['completed_lessons'] = [];
        $data['total_completed_lessons'] = [];
        foreach ($data['enlists'] as $enlist) {
            $data['completed_lessons'][] = EnlistLesson::where('enlist_id', $enlist->id)->whereIn('status_lesson_id', [1, 3, 4])->get();
            $data['total_completed_lessons'][] = count(EnlistLesson::where('enlist_id', $enlist->id)->where('status_lesson_id', '1')->get());
        }
        $data['completed_courses'] = [];
        foreach ($data['enlists'] as $key => $enlist) {
            if (count($data['completed_lessons'][$key]) == $data['lessons_by_enlist'][$key] ) {
                $data['completed_courses'][] = 1;
            } else {
                $data['completed_courses'][] = 0;
            }
        }
        // dd($data['completed_courses']);
        return view('student.dashboard.index', $data);

    }
}
