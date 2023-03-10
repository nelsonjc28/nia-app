<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\Enlist;
use App\Models\EnlistLesson;
use App\Models\Lesson;
use Illuminate\Database\Seeder;
use League\CommonMark\Extension\CommonMark\Node\Inline\Code;

class AddfinalLessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //El curso ha finalizado
        Enlist::all()->each(function (Enlist $enlist) {
            $course = Course::where('id', $enlist->course_id)->first();
            $arrChaptersId = Chapter::where('course_id', $course->id)->pluck('id');

            $finalLesson = Lesson::whereIn('chapter_id', $arrChaptersId)
                ->where('title', 'LIKE', '%El curso ha finalizado%')->first();

            if ($finalLesson) {
                $lesson = EnlistLesson::where('enlist_id', $enlist->id)
                    ->where('lesson_id', $finalLesson->id)->first();
                if ($lesson == null) {
                    EnlistLesson::create([
                        'status_lesson_id' => 2,
                        'enlist_id' => $enlist->id,
                        'lesson_id' => $finalLesson->id,
                    ]);
                }
            }
        });
    }
}
