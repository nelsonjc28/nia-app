<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Lesson;
use Illuminate\Http\Request;

class ChapterController extends Controller
{
    protected const ACTIVE = 1;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function getChapters($course_id)
    {
        $chapters = Chapter::select(['id', 'name', 'state_id', 'course_id'])
            ->where('course_id', $course_id)->where('state_id', self::ACTIVE)->get();
        return response()->json($chapters);
    }

    public function data($course_id, $query = null)
    {
        $chapters = Chapter::query();
        $chapters = $chapters->where('course_id', $course_id);
        if ($query) {
            $chapters = $chapters->where('name', 'LIKE', '%' . $query . '%');
        }

        $chapters = $chapters->groupBy('id')->orderBy('position', 'ASC')->paginate(12);
        return response()->json([
            view('admin.course.sectionChapter.tcontent', compact('chapters'))->render(),
            view('admin.course.sectionChapter.pagination', compact('chapters'))->render(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string:250',
            'state_id' => 'required|integer',
            'course_id' => 'required|integer',
        ]);

        $chapter = Chapter::create([
            'name' => $request->name,
            'state_id' => $request->state_id,
            'course_id' => $request->course_id,
            'position' => $this->createPosition($request->course_id),

        ]);

        return response()->json([
            $chapter,
            $chapter->state,
        ]);
    }

    public function createPosition($course_id)
    {
        return $this->totalChapters($course_id) + 1;
    }

    public function totalChapters($course_id)
    {
        return Chapter::select('course_id')->where('course_id', $course_id)->count();
    }

    public function show(Chapter $chapter)
    {
        return response()->json([
            $chapter,
            $chapter->state,
            $chapter->gender,
        ]);
    }

    public function update(Request $request, Chapter $chapter)
    {

        $request->validate([
            'name' => 'required|string:250',
            'state_id' => 'required|integer',
            'position' => 'required|integer',
        ]);

        $chapter->update([
            'name' => $request->name,
            'state_id' => $request->state_id,
            'position' => $this->isChangingPosition($chapter, $request->position),
        ]);


        return response()->json([
            $chapter,
            $chapter->state,
        ]);
    }

    public function isChangingPosition(Chapter $chapter, $newPosition)
    {
        if ($newPosition > $chapter->position) {
            $this->updateChaptersDown($newPosition, $chapter->position, $chapter->id, $chapter->course_id);
        } else if ($newPosition < $chapter->position) {
            $this->updateChaptersUp($newPosition, $chapter->position, $chapter->id, $chapter->course_id);
        }
        return $newPosition;
    }

    public function updateChaptersDown($newPosition, $oldPosition, $currentClassId, $course_id)
    {
        Chapter::where('course_id', $course_id)->whereNotIn('id', [$currentClassId])
            ->whereBetween('position', [$oldPosition, $newPosition])->get()
            ->each(function (Chapter $chapter) {
                dump($chapter);
                $chapter->position = $chapter->position - 1;
                $chapter->save();
            });
    }

    public function updateChaptersUp($newPosition, $oldPosition, $currentClassId, $course_id)
    {
        Chapter::where('course_id', $course_id)->whereNotIn('id', [$currentClassId])->whereBetween('position', [$newPosition, $oldPosition])
            ->get()->each(function (Chapter $chapter) {
                $chapter->position = $chapter->position + 1;
                $chapter->save();
            });
    }

    public function delete(Chapter $chapter)
    {
        $this->reorderLesson($chapter);

        $chapter->delete();

        return response()->json($chapter);
    }

    public function reorderLesson(Chapter $chapter)
    {
        $chapterIds = $this->chapterIds($chapter);

        $totalLessons = $chapter->lesson->count();

        Lesson::whereIn('chapter_id', $chapterIds)->get()->each(function (Lesson $lesson) use ($totalLessons) {
            $lesson->position = $lesson->position - $totalLessons;
            $lesson->save();
        });
    }

    public function chapterIds(Chapter $chapter)
    {
        return Chapter::where('course_id', $chapter->course_id)
            ->where('position', '>', $chapter->position)->pluck('id');
    }
}
