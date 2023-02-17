<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\EnlistLessonResource;
use App\Models\EnlistResource;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnlistResourceController extends Controller
{

    protected const ACTIVE = 1;
    protected const SINREALIZAR = 2;


    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Course $course)
    {
        $isEnlist = EnlistResource::where('course_id', $course->id)
            ->where('user_id', Auth::user()->id)->count();
        $enlist = '';
        if ($isEnlist == 0) {
            $enlist = EnlistResource::create([
                'state_id' => self::ACTIVE,
                'course_id' => $course->id,
                'user_id'  => Auth::user()->id,
            ]);

            $chapters_id = $this->getChapterIds($course);
            Lesson::whereIn('chapter_id', $chapters_id)->get()->each(function (Lesson $lesson) use ($enlist) {
                EnlistLessonResource::create([
                    'status_lesson_id' => self::SINREALIZAR,
                    'enlist_resource_id' => $enlist->id,
                    'lesson_id' => $lesson->id,
                ]);
            });
        } else {

            $enlist = EnlistResource::where('course_id', $course->id)
                ->where('user_id', Auth::user()->id)->first();
        }

        return redirect()->route('resourceContent', $enlist->id);
    }

    public function getChapterIds(Course $course)
    {
        return Chapter::where('course_id', $course->id)->pluck('id');
    }
}
