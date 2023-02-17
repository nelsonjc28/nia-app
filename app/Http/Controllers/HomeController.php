<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\CourseFront;
use App\Models\Enlist;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        /*  $this->middleware('auth'); */
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        $courses = CourseFront::with('course')->get()->map(function ($courseFront) {
            $ListedUser = 0;
            $chapterIds = $this->getChapterIds($courseFront->course_id);
            if (Auth::check()) {
                $listedUserQuery = Enlist::where('course_id', $courseFront->course_id)
                    ->where('user_id', Auth::user()->id)->first();
                $ListedUser = $listedUserQuery != null ? $listedUserQuery->id : 0;
            }
          /*   dd($ListedUser); */
            return [
                'id' => $courseFront->course_id,
                'title' => $courseFront->course->title,
                'sub_short_detail' => $courseFront->course->sub_short_detail,
                'category' => $courseFront->course->category->name,
                'image' => $courseFront->course->image->image,
                'listedUser' => $ListedUser,
                'totalLessons' => $this->getTotalLessons($chapterIds),
            ];
        });

        $categories = Category::select(['id','icon', 'name'])->get();

        return view('home', compact('courses', 'categories'));
    }

    public function getChapterIds($course_id)
    {
        return Chapter::where('course_id', $course_id)
            ->pluck('id');
    }

    public function getTotalLessons($chapterIds)
    {
        return Lesson::whereIn('chapter_id', $chapterIds)
            ->count();
    }
}
