<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ActivityAnswer;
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
    public function index(Request $request)
    {
        // dd($request);
        $search = null;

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
                'category_id' => $courseFront->course->category->id,
                'image' => $courseFront->course->image->image,
                'listedUser' => $ListedUser,
                'totalLessons' => $this->getTotalLessons($chapterIds),
            ];
        });
        $coursesSearch = null;
        if ($request->search) {
            $search = $request->search;
            $coursesSearch = Course::where('title', 'LIKE', '%' . $search . '%')->with('category')->get()->map(function ($courseFront) {
                $chapterIds = $this->getChapterIds($courseFront->id);
                return [
                    'id' => $courseFront->id,
                    'title' => $courseFront->title,
                    'sub_short_detail' => $courseFront->sub_short_detail,
                    'category' => $courseFront->category->name,
                    'category_id' => $courseFront->category->id,
                    'image' => $courseFront->image->image,
                    'totalLessons' => $this->getTotalLessons($chapterIds),

                ];
            });
            // dd($coursesSearch);
        }
        $categories = Category::select(['id', 'icon', 'name', 'password'])->with('subcategories');
        // Comentamos la lógica que filtraba las categorías para que siempre se muestren
        // if (Auth::check()) {
        //     if (Auth::user()->category_id != null) {
        //         $categories->where('id', Auth::user()->category_id);
        //     }
        // }
        $categories = $categories->get();

        return view('home', compact('courses', 'categories', 'search', 'coursesSearch'));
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

    public function changeStatusActivityAnswers()
    {
        ActivityAnswer::all()->each(function (ActivityAnswer $answer) {
            $answer->status = 'sent';
            $answer->save();
        });
    }
}
