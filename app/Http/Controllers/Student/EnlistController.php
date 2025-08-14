<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ActivityNotification;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Enlist;
use App\Models\EnlistLesson;
use App\Models\Lesson;
use App\Models\User;
use App\Notifications\UserAnsweredActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;


class EnlistController extends Controller
{

    protected const ACTIVE = 1;
    protected const SINREALIZAR = 2;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Course $course)
    {
        $enlist = Enlist::where('user_id', Auth::user()->id)
            ->where('course_id', $course->id)->first();


        if ($enlist == null) {
            $enlist = Enlist::create([
                'state_id' => self::ACTIVE,
                'course_id' => $course->id,
                'user_id'  => Auth::user()->id,
            ]);

            $chapters_id = $this->getChapterIds($course);

            $this->enlistLessons($chapters_id, $enlist->id);

            //notificacion de inscripcion de alumno en el curso
            $enlistLesson = EnlistLesson::where('enlist_id', $enlist->id)->orderBy('id', 'ASC')->first();
            $user_id = $enlistLesson->enlist->course->user_id;

            $this->notificationEnlist($enlistLesson->id, $user_id, $enlist->id);
        }
        return redirect()->route('coursedetail', $course->id)->with('success', 'se ha enlistado exitosamente');
    }

    public function storeQr(Course $course)
    {
        $enlist = Enlist::where('user_id', Auth::user()->id)
            ->where('course_id', $course->id)->first();
        if ($enlist == null) {
            $enlist = Enlist::create([
                'state_id' => self::ACTIVE,
                'course_id' => $course->id,
                'user_id'  => Auth::user()->id,
            ]);

            $chapters_id = $this->getChapterIds($course);

            $this->enlistLessons($chapters_id, $enlist->id);

            //notificacion de inscripcion de alumno en el curso
            $enlistLesson = EnlistLesson::where('enlist_id', $enlist->id)->orderBy('id', 'ASC')->first();
            $user_id = $enlistLesson->enlist->course->user_id;

            $this->notificationEnlist($enlistLesson->id, $user_id, $enlist->id);
        }
        return redirect()->route('courseContent', $enlist->id);
    }

    public function enlistLessons($chaptersId, $enlistId)
    {

        Lesson::whereIn('chapter_id', $chaptersId)->get()->each(function (Lesson $lesson) use ($enlistId) {
            EnlistLesson::create([
                'status_lesson_id' => self::SINREALIZAR,
                'enlist_id' => $enlistId,
                'lesson_id' => $lesson->id,
            ]);
        });
    }

    public function getChapterIds(Course $course)
    {
        return Chapter::where('course_id', $course->id)->pluck('id');
    }

    public function notificationEnlist($enlist_lesson_id, $user_id, $enlist_id)
    {
        /* ActivityNotification::create([
            'enlist_lesson_id' => $enlist_lesson_id,
            'user_id' => $user_id,
            'enlist_id' => $enlist_id,
        ]); */
        $user = User::find($user_id);
        try {
            $studentName = Auth::user()->name ?? 'Estudiante';
            $activityName = 'Inscripción al curso';
            Notification::send($user, new UserAnsweredActivity($studentName, $activityName));
        } catch (\Exception $e) {
        }
    }
}
