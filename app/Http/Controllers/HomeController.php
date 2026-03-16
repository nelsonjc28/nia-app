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
use Illuminate\Support\Facades\Log;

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
        $search = null;

        $courses = CourseFront::with(['course.image', 'course.category'])->get()->map(function ($courseFront) {
            $ListedUser = 0;
            $chapterIds = $this->getChapterIds($courseFront->course_id);

            if (Auth::check()) {
                $listedUserQuery = Enlist::where('course_id', $courseFront->course_id)
                    ->where('user_id', Auth::user()->id)->first();
                $ListedUser = $listedUserQuery != null ? $listedUserQuery->id : 0;
            }
            $url = $courseFront->course->image->url;
            $file_headers = @get_headers($url);

            if (!$file_headers || $file_headers[0] == 'HTTP/1.1 404 Not Found') {
                Log::error("La imagen no existe en Backblaze: " . $url);
            } else {
                Log::info("Imagen conectada con éxito");
            }
            return [
                //'id' => $courseFront->course_id,
                //'title' => $courseFront->course->title,
                'sub_short_detail' => $courseFront->course->sub_short_detail,
                'category' => $courseFront->course->category->name,
                'category_id' => $courseFront->course->category->id,
                // AQUÍ LA MAGIA: Llamamos al atributo 'url' definido en el modelo Image
                //'image' => $courseFront->course->image ? $courseFront->course->image->url : asset('default-image.jpg'),
                'listedUser' => $ListedUser,
                'totalLessons' => $this->getTotalLessons($chapterIds),
                'id' => $courseFront->course_id,
                'title' => $courseFront->course->title,
                // ... otros campos
                'image' => $courseFront->course->image ? $courseFront->course->image->url : asset('default.png'),
                /* 'image' => $courseFront->course->image ? $courseFront->course->image->url : asset('default.jpg'), */

            ];
        });


        $coursesSearch = null;
        if ($request->search) {
            $search = $request->search;
            $coursesSearch = Course::where('title', 'LIKE', '%' . $search . '%')
                ->with(['category', 'image']) // Cargamos la relación image
                ->get()->map(function ($course) {
                    $chapterIds = $this->getChapterIds($course->id);
                    return [
                        'id' => $course->id,
                        'title' => $course->title,
                        'sub_short_detail' => $course->sub_short_detail,
                        'category' => $course->category->name,
                        'category_id' => $course->category->id,
                        // También aquí usamos el accessor
                        'image' => $course->image ? $course->image->url : asset('default-image.jpg'),
                        'totalLessons' => $this->getTotalLessons($chapterIds),
                    ];
                });
        }

        $categories = Category::select(['id', 'icon', 'name', 'password'])->with('subcategories')->get();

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
