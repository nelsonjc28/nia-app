<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Img;
use App\Models\Lesson;
use App\Models\Video;
use App\Models\Image;
use App\Models\Pdf;
use App\Models\Read;
use App\Models\Activity;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Compressed;
use App\Models\State;
use App\Models\LessonType;
use App\Models\Response;
use App\Support\ReindexCourseLessons;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Notifications\Action;
use Session;

class LessonController extends Controller
{
    use ReindexCourseLessons;

    protected const VIDEO = 1;
    protected const IMAGE = 2;
    protected const COMPRESSED = 3;
    protected const PDF = 4;
    protected const ACTIVITY = 5;
    protected const READ = 6;
    protected const ACTIVE = 1;

    public function __construct()
    {
        $this->middleware('auth')->except(['assignNewLessonToStudents']);
    }

    public function data($course_id, $query = null)
    {
        $lessons = Lesson::query();

        $ids = $this->chapterIds($course_id);
        $lessons = $lessons->whereIn('chapter_id', $ids);

        $haveFinalClass = Lesson::whereIn('chapter_id', $ids)->where('title', 'El curso ha finalizado')->count();
        $lessons = $lessons->orderBy('position', 'ASC')->get();
        return response()->json([
            view('admin.course.sectionLesson.tcontent', compact('lessons'))->render(),
            view('admin.course.sectionLesson.pagination', compact('haveFinalClass'))->render(),
        ]);
    }

    public function chapterIds($course_id)
    {
        return Chapter::where('course_id', $course_id)->pluck('id');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string:250',
            'chapter_id' => 'required|integer',
            'state_id' => 'required|integer',
            'lesson_type_id' => 'required|integer',
            'instructions' => 'required|string:250',
        ]);

        $lesson = Lesson::create([
            'title' => $request->title,
            'state_id' => $request->state_id,
            'chapter_id' => $request->chapter_id,
            'lesson_type_id' => $request->lesson_type_id,
            'instructions' => $request->instructions,


        ]);
        //obtenemos el nombre de la funcion a ejecutar y la llamamos
        $methodName = $this->typeLesson($request->lesson_type_id);

        $this->$methodName($lesson, $request);
        return response()->json([
            $lesson,
            $lesson->state,
            $methodName
        ]);
    }

    public function storeResponse(Request $request)
    {
        $request->validate([
            'activity_id' => 'required|integer',
            'response_type_id' => 'required|integer',
            'question' => 'required|string:250',
            'option_a' => 'required|string:250',
            'option_b' => 'required|string:250',
            'option_c' => 'required|string:250',
            'option_d' => 'required|string:250',
        ]);
        $activity = Activity::where('id', $request->activity_id)->first();
        $this->createSelectMultiple($activity, $request);
        return response()->json($activity->lesson_id);
    }

    public function finalClass(Course $course)
    {

        $finalChapter = $this->createChapter('Finalizacion', 1, $course->id);

        $lesson = Lesson::create([
            'title' => "El curso ha finalizado",
            'state_id' => self::ACTIVE,
            'chapter_id' => $finalChapter->id,
            'lesson_type_id' => self::READ,
            'instructions' => '',


        ]);

        return response()->json([
            $lesson,
            $lesson->state,
        ]);
    }
    public function createChapter($chapterName, $state, $course)
    {
        return Chapter::create([
            'name' => $chapterName,
            'state_id' => $state,
            'course_id' => $course,
            'position' => $this->createPositionChapter($course),

        ]);
    }
    public function createPositionChapter($course_id)
    {
        return $this->totalChapters($course_id) + 1;
    }

    public function typeLesson($lessonType)
    {
        if ($lessonType == self::VIDEO) {
            return 'createVideo';
        } else if ($lessonType == self::IMAGE) {
            return 'createImage';
        } else if ($lessonType == self::COMPRESSED) {
            return 'createCompressed';
        } else if ($lessonType == self::PDF) {
            return 'createPdf';
        } else if ($lessonType == self::ACTIVITY) {
            return 'createActivity';
        } else if ($lessonType == self::READ) {
            return 'createRead';
        }
    }

    public function createVideo(Lesson $lesson, Request $request)
    {
        $fileName = '';
        if ($request->checkVideo == 'url') {
            $fileName = $request->video_url;
        } else {

            if ($request->hasFile('video')) {
                $video = $request->file('video');
                $destinationPath = 'courses/lessons/video/';
                $fileName = $this->saveStorege($video, $destinationPath);
            }
        }

        Video::create([
            'type' => $request->checkVideo,
            'url' => $fileName,
            'videoable_id' => $lesson->id,
            'videoable_type' => get_class($lesson),
        ]);
    }

    public function createPdf(Lesson $lesson, Request $request)
    {
        $fileName = '';
        if ($request->checkPdf == 'url') {
            if ($request->hasFile('pdf_url')) {
                $pdf = $request->file('pdf_url');
                $destinationPath = 'courses/lessons/pdf/';
                $fileName = $this->saveStorege($pdf, $destinationPath);
            }
        } else {

            if ($request->hasFile('pdf')) {
                $pdf = $request->file('pdf');
                $destinationPath = 'courses/lessons/pdf/';
                $fileName = $this->saveStorege($pdf, $destinationPath);
            }
        }

        Pdf::create([
            'type' => $request->checkPdf,
            'url' => $fileName,
            'pdfable_id' => $lesson->id,
            'pdfable_type' => get_class($lesson),
        ]);
    }

    public function createCompressed(Lesson $lesson, Request $request)
    {
        $fileName = '';
        if ($request->checkZip == 'url') {
            $fileName = $request->checkZip;
        } else {

            if ($request->hasFile('zip')) {
                $zip = $request->file('zip');
                $destinationPath = 'courses/lessons/compressed/';
                $fileName = $this->saveStorege($zip, $destinationPath);
            }
        }

        Compressed::create([
            'type' => $request->checkZip,
            'url' => $fileName,
            'compressedable_id' => $lesson->id,
            'compressedable_type' => get_class($lesson),
        ]);
    }

    public function createRead(Lesson $lesson, Request $request)
    {
        Read::create([
            'content' => $request->content,
            'readable_id' => $lesson->id,
            'readable_type' => get_class($lesson),
        ]);
    }

    public function createActivity(Lesson $lesson, Request $request)
    {
        $activity = Activity::create([
            'title' => $request->title,
            'description' => $request->activity_description,
            'activity_type_id' => $request->activity_type_id,
            'lesson_id' => $lesson->id,
        ]);

        if ($activity->activity_type_id == 2) {
            $this->createSelectMultiple($activity, $request);
        }
    }

    public function createSelectMultiple(Activity $activity, Request $request)
    {

        Response::create([
            'question' => $request->question,
            'activity_id' => $activity->id,
            'response_type_id' => $request->response_type_id,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
        ]);
    }

    public function saveStorege($file, $path)
    {
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $path = rtrim($path, '/');
        Storage::putFileAs($path, $file, $fileName);

        return $fileName;
    }

    public function createImage(Lesson $lesson, Request $request)
    {
        $fileName = '';
        if ($request->checkImage == 'url') {
            $fileName = $request->image_url;
        } else {
            if ($request->hasFile('Image')) {
                $image = $request->file('Image');
                $fileName = time() . '.' . $image->getClientOriginalExtension();
                $thumbnailImage = Img::make($image);
                $thumbnailImage->resize(400, 400);
                $tempPath = storage_path('app/temp/' . $fileName);
                if (!File::isDirectory(dirname($tempPath))) {
                    File::makeDirectory(dirname($tempPath), 0755, true);
                }
                $thumbnailImage->save($tempPath);
                Storage::putFileAs('courses/lessons/image', new \Illuminate\Http\File($tempPath), $fileName);
                @unlink($tempPath);
            }
        }

        Image::create([
            'type' => $request->checkImage,
            'image' => $fileName,
            'imageable_id' => $lesson->id,
            'imageable_type' => get_class($lesson),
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

    public function show(Lesson $lesson)
    {
        return response()->json([
            $lesson,
            $lesson->state,
            [
                $lesson->activity,
                $lesson->activity ? ($lesson->activity->response ?  $lesson->activity->response : null) : null,
            ],
            $lesson->video,
            $lesson->pdf,
            $lesson->read,
            $lesson->compressed,
            $lesson->image,


        ]);
    }

    public function lastLesson(Course $course)
    {
        $lastChapter = $this->lastChapter($course->id);
        if ($lastChapter != null) {
            $lastlesson = $this->lastClassOfChapter($lastChapter->id);
            if ($lastlesson == null) {
                $chapter = Chapter::where('position', '<', $lastChapter->position)
                    ->where('course_id', $course->id)
                    ->orderBy('position', 'DESC')->first();
                return response()->json($this->lastClassOfChapter($chapter->id));
            } else {
                return response()->json($lastlesson);
            }
        }
    }

    function lastChapter($course_id)
    {
        return Chapter::where('course_id', $course_id)
            ->where('name', '!=', 'Finalizacion')->orderBy('position', 'DESC')->first();
    }

    public function showResponse(Response $response)
    {
        return response()->json($response);
    }

    public function update(Request $request, Lesson $lesson)
    {

        $request->validate([
            'title' => 'required|string:250',
            'chapter_id' => 'required|integer',
            'state_id' => 'required|integer',
            'lesson_type_id' => 'required|integer',
            'instructions' => 'required|string:250',
        ]);

        try {
            $position = $this->calcNewPosition($lesson, $request);
            $methodName = $this->updateTypeLesson($request->lesson_type_id);
            $this->$methodName($lesson, $request);
            $this->deleteRelation($lesson, $request->lesson_type_id);

            $lesson->update([
                'title' => $request->title,
                'state_id' => $request->state_id,
                'position' => $position,
                'lesson_type_id' => $request->lesson_type_id,
                'instructions' => $request->instructions,
            ]);


            return response()->json([
                $lesson,
                $lesson->state,
            ]);
        } catch (customException $e) {
            return response()->json(['error' => $e->errorMessage(), 404]);
        }
    }

    public function updateResponse(Request $request, Response $response)
    {

        $request->validate([
            'response_id' => 'required|integer',
            'activity_id' => 'required|integer',
            'response_type_id' => 'required|integer',
            'question' => 'required|string:250',
            'option_a' => 'required|string:250',
            'option_b' => 'required|string:250',
            'option_c' => 'required|string:250',
            'option_d' => 'required|string:250',
        ]);
        $activity = Activity::where('id', $request->activity_id)->first();
        $this->updateSelectMultiple($response, $request);
        return response()->json($activity->lesson_id);
    }

    public function calcNewPosition(Lesson $lesson, Request $request)
    {
        if (($lesson->chapter_id != $request->chapter_id) && ($lesson->position == $request->position)) {
            //optenesmos la posicion del capitulo para saber si es mayor
            $chapter = Chapter::where('id', $request->chapter_id)->first();
            //comparamos si es mayor
            if ($lesson->chapter->position > $chapter->position) {
                $newPosition = $this->upgradeUp($lesson, $request, $chapter->position);
            } else if ($lesson->chapter->position < $chapter->position) {
                $newPosition = $this->upgradeDown($lesson, $request, $chapter->position);
            }
            //actualizamos el capitulo de la clase
            $this->changeChapter($lesson, $chapter->id);
            return $newPosition;
        } else if (($lesson->chapter_id == $request->chapter_id) && ($lesson->position != $request->position)) {

            $lastClass = $this->lastClassOfChapter($lesson->chapter_id);
            $firstClass = $this->firstClassOfChapter($lesson->chapter_id);

            return $this->isWithinRange($lesson, $request, $lastClass, $firstClass);
        } else if (($lesson->chapter_id != $request->chapter_id) && ($lesson->position != $request->position)) {
            $chapter = Chapter::where('id', $request->chapter_id)->first();

            $lastClass = $this->lastClassOfChapter($request->chapter_id);
            $firstClass = $this->firstClassOfChapter($request->chapter_id);

            if ($lesson->chapter->position > $chapter->position) {

                //verificar que el cap contenga clases
                if ($lastClass && $firstClass) {
                    //verificar que la nueva posicion este dentro del rango del capitulo
                    if (($firstClass->position <= intval($request->position)) && ($lastClass->position >= intval($request->position))) {
                        $chapterIds = $this->chapterIds($lesson->chapter->course_id);
                        $lessonBetween = Lesson::whereIn('chapter_id', $chapterIds)->whereBetween('position', [$request->position, $lesson->position])
                            ->where('chapter_id', $request->chapter_id)->whereNotIn('id', [$lesson->id])->get();
                        $this->addOneFromClasses($lessonBetween);
                    }
                } else {
                    throw new Exception('este capitulo no posee clases, si desea asignar una clase, solo cambie la clase de capitulo y se le asignara una posicion automaticamente');
                }
            } else if ($lesson->chapter->position < $chapter->position) {

                if (($firstClass->position <= intval($request->position)) && ($lastClass->position >= intval($request->position))) {

                    $lessonBetween = $this->getBetween($lesson, $request->position);

                    $this->subtractOneFromClasses($lessonBetween);
                }
            }
            //actualizamos el capitulo de la clase
            $this->changeChapter($lesson, $chapter->id);
            return $request->position;
        }

        return $request->position;
    }

    public function isWithinRange(Lesson $lesson, Request $request, $lastClass, $firstClass)
    {
        if (($firstClass->position <= intval($request->position)) && ($lastClass->position >= intval($request->position))) {
            //verificar si esta en el rango del capitulo

            if ($lesson->position <= intval($request->position)) {
                $lessonBetween = $this->getBetween($lesson, $request->position);
                $this->subtractOneFromClasses($lessonBetween);
            } else if ($lesson->position >= intval($request->position)) {


                $lessonBetween = Lesson::whereBetween('position', [$request->position, $lesson->position])
                    ->where('chapter_id', $lesson->chapter_id)->whereNotIn('id', [$lesson->id])->get();

                $this->addOneFromClasses($lessonBetween);
            }
            //menor que el rango
        } else if ($firstClass->position > intval($request->position)) {

            $findLessonInPosition = Lesson::join('chapters', 'lessons.chapter_id', '=', 'chapters.id')
                ->select([
                    'lessons.id as id',
                    'lessons.position as position',
                    'chapters.course_id as course_id',
                    'chapters.id as chapter_id',

                ])->where('chapters.course_id', $lesson->chapter->course_id)->where('lessons.position', $request->position)->first();

            $chapterIds = $this->chapterIds($lesson->chapter->course_id);
            $lessonBetween = Lesson::whereIn('chapter_id', $chapterIds)
                ->whereBetween('position', [$request->position, $lesson->position])
                ->whereNotIn('id', [$lesson->id])->get();

            $this->addOneFromClasses($lessonBetween);
            //pasamos la leccion al capitulo al que pertenece la nueva posicion
            $this->changeChapter($lesson, $findLessonInPosition->chapter_id);
        } else if ($lastClass->position < intval($request->position)) {

            $findLessonInPosition = Lesson::join('chapters', 'lessons.chapter_id', '=', 'chapters.id')
                ->select([
                    'chapters.course_id as course_id',
                    'lessons.chapter_id as chapter_id',
                    'lessons.id as id',
                    'lessons.position as position',
                ])->where('chapters.course_id', $lesson->chapter->course_id)
                ->where('lessons.position', $request->position)->first();

            $lessonBetween = $this->getBetween($lesson, $request->position);
            $this->subtractOneFromClasses($lessonBetween);
            //pasamos la leccion al capitulo al que pertenece la nueva posicion

            $this->changeChapter($lesson, $findLessonInPosition->chapter_id);
        }
        return $request->position;
    }

    public function changeChapter(Lesson $lesson, $chapter_id)
    {
        $lesson->chapter_id = $chapter_id;
        $lesson->save();
    }
    public function totalClassesChapter($chapter_id)
    {
        return Lesson::where('chapter_id', $chapter_id)->count();
    }
    public function lastClassOfChapter($chapter_id)
    {
        return Lesson::where('chapter_id', $chapter_id)->orderBy('position', 'DESC')->first();
    }

    public function firstClassOfChapter($chapter_id)
    {
        return Lesson::where('chapter_id', $chapter_id)->orderBy('position', 'ASC')->first();
    }

    public function upgradeUp(Lesson $lesson, Request $request, $position)
    {
        $lastlesson = $this->lastClassOfChapter($request->chapter_id);
        $newPosition = '';
        if ($lastlesson) {
            $newPosition = $lastlesson->position + 1;

            //optenemos todas las lecciones entre la posisicoon anterior del la clase y la ultima del capitulo
            $chapterIds = $this->chapterIds($lesson->chapter->course_id);
            $lessonsBetween = Lesson::whereIn('chapter_id', $chapterIds)
                ->whereBetween('position', [$position, $lesson->position])
                ->whereNotIn('id', [$lesson->id, $lastlesson->id])->get();

            //corregimos las posiciones
            $this->addOneFromClasses($lessonsBetween);
        } else {
            //si el capitulo actual no posee clases entonces se toma la ultima clase del anterior
            $chapter = Chapter::where('position', '<', $position)
                ->where('course_id', $lesson->chapter->course_id)
                ->orderBy('position', 'DESC')->first();
            if ($chapter != null) {
                $lastLessonOfPreviousChapter = $this->lastClassOfChapter($chapter->id);
                $newPosition = $lastLessonOfPreviousChapter->position + 1;
            } else {
                $newPosition = 1;
            }
            $chapterIds = $this->chapterIds($lesson->chapter->course_id);

            $lessonsBetween = Lesson::whereIn('chapter_id', $chapterIds)
                ->whereBetween('position', [$newPosition, $lesson->position])
                ->whereNotIn('id', [$lesson->id])->get();

            $this->addOneFromClasses($lessonsBetween);
        }

        return $newPosition;
    }

    public function upgradeDown(Lesson $lesson, Request $request, $position)
    {
        $lastlesson = $this->lastClassOfChapter($request->chapter_id);
        $newPosition = '';
        if ($lastlesson) {
            $newPosition = $lastlesson->position;

            //optenemos todas las lecciones entre la posisicoon anterior del la clase y la ultima del capitulo
            $lessonsBetween = $this->getBetween($lesson, $lastlesson->position);

            //corregimos las posiciones
            $this->subtractOneFromClasses($lessonsBetween);
        } else {
            //si el capitulo actual no posee clases entonces se toma la ultima clase del anterior
            $chapter = Chapter::where('position', '<', $position)
                ->where('course_id', $lesson->chapter->course_id)
                ->orderBy('position', 'DESC')->first();
            $lastLessonOfPreviousChapter = $this->lastClassOfChapter($chapter->id);
            $newPosition = $lastLessonOfPreviousChapter->position;
            $lessonsBetween = $this->getBetween($lesson, $lastLessonOfPreviousChapter->position);
            $this->subtractOneFromClasses($lessonsBetween);
        }

        return $newPosition;
    }

    public function subtractOneFromClasses($lessonsBetween)
    {
        $lessonsBetween->each(function (Lesson $lesson) {
            $lesson->position = $lesson->position - 1;
            $lesson->save();
        });
    }

    public function addOneFromClasses($lessonsBetween)
    {
        $lessonsBetween->each(function (Lesson $lesson) {
            $lesson->position = $lesson->position + 1;
            $lesson->save();
        });
    }

    public function getBetween(Lesson $lesson, $position)
    {
        $chapterIds = $this->chapterIds($lesson->chapter->course_id);
        return Lesson::whereIn('chapter_id', $chapterIds)
            ->whereBetween('position', [$lesson->position, $position])
            ->whereNotIn('id', [$lesson->id])->get();
    }

    public function UpdateTypeLesson($lessonType)
    {
        if ($lessonType == self::VIDEO) {
            return 'updateVideo';
        } else if ($lessonType == self::IMAGE) {
            return 'updateImage';
        } else if ($lessonType == self::COMPRESSED) {
            return 'updateCompressed';
        } else if ($lessonType == self::PDF) {
            return 'updatePdf';
        } else if ($lessonType == self::ACTIVITY) {
            return 'updateActivity';
        } else if ($lessonType == self::READ) {
            return 'updateRead';
        }
    }

    public function updateVideo(Lesson $lesson, Request $request)
    {
        $fileName = '';
        if ($request->checkVideo == 'url') {
            $fileName = $request->video_url;
        } else {

            if ($request->hasFile('video')) {
                $video = $request->file('video');
                $destinationPath = 'courses/lessons/video/';
                $fileName = $this->saveStorege($video, $destinationPath);
            }
        }

        $video = $lesson->video;
        if ($video) {
            $video->type = $request->checkVideo;
            $video->url = $fileName == '' ? $video->url : $fileName;
            $video->save();
        } else {
            $this->createVideo($lesson, $request);
        }
    }

    public function updatePdf(Lesson $lesson, Request $request)
    {
        $fileName = '';
        if ($request->checkPdf == 'url') {
            if ($request->hasFile('pdf_url')) {
                $pdf = $request->file('pdf_url');
                $destinationPath = 'courses/lessons/pdf/';
                $fileName = $this->saveStorege($pdf, $destinationPath);
            }
        } else {

            if ($request->hasFile('pdf')) {
                $pdf = $request->file('pdf');
                $destinationPath = 'courses/lessons/pdf/';
                $fileName = $this->saveStorege($pdf, $destinationPath);
            }
        }
        $pdf = $lesson->pdf;
        if ($pdf) {
            $pdf->type = $request->checkPdf;
            $pdf->url = $fileName == '' ?  $pdf->url : $fileName;
            $pdf->save();
        } else {
            $this->createPdf($lesson, $request);
        }
    }

    public function updateCompressed(Lesson $lesson, Request $request)
    {
        $fileName = '';
        if ($request->checkZip == 'url') {
            $fileName = $request->zip_url;
        } else {

            if ($request->hasFile('zip')) {
                $zip = $request->file('zip');
                $destinationPath = 'courses/lessons/compressed/';
                $fileName = $this->saveStorege($zip, $destinationPath);
            }
        }
        $compressed = $lesson->compressed;
        if ($compressed) {
            $compressed->type = $request->checkZip;
            $compressed->url = $fileName == '' ? $compressed->url : $fileName;
            $compressed->save();
        } else {
            $this->createCompressed($lesson, $request);
        }
    }

    public function updateRead(Lesson $lesson, Request $request)
    {
        $read = $lesson->read;
        if ($read) {
            $read->content = $request->content;
            $read->save();
        } else {
            $this->createRead($lesson, $request);
        }
    }

    public function updateActivity(Lesson $lesson, Request $request)
    {
        $activity = $lesson->activity;
        $activity->title = $request->activity_name;
        $activity->description = $request->activity_description;
        $activity->activity_type_id = $request->activity_type_id;
        $activity->save();
    }

    public function updateSelectMultiple(Response $response, Request $request)
    {
        $response->question = $request->question;
        $response->response_type_id = $request->response_type_id;
        $response->option_a = $request->option_a;
        $response->option_b = $request->option_b;
        $response->option_c = $request->option_c;
        $response->option_d = $request->option_d;
        $response->save();
    }
    public function updateImage(Lesson $lesson, Request $request)
    {
        $fileName = '';
        if ($request->checkImage == 'url') {
            $fileName = $request->image_url;
        } else {
            if ($request->hasFile('Image')) {
                $image = $request->file('Image');
                $fileName = time() . '.' . $image->getClientOriginalExtension();
                $thumbnailImage = Img::make($image);
                $thumbnailImage->resize(400, 400);
                $tempPath = storage_path('app/temp/' . $fileName);
                if (!File::isDirectory(dirname($tempPath))) {
                    File::makeDirectory(dirname($tempPath), 0755, true);
                }
                $thumbnailImage->save($tempPath);
                Storage::putFileAs('courses/lessons/image', new \Illuminate\Http\File($tempPath), $fileName);
                @unlink($tempPath);
            }
        }
        $image = $lesson->image;
        if ($image) {
            $image->type = $request->checkImage;
            $image->image = $fileName == '' ? $image->image  : $fileName;
            $image->save();
        } else {
            $this->createImage($lesson, $request);
        }
    }

    public function deleteRelation(Lesson $lesson, $lessonType)
    {
        if (($lesson->lesson_type_id != $lessonType) && ($lesson->lesson_type_id == self::VIDEO)) {
            $lesson->video->delete();
        } else if (($lesson->lesson_type_id != $lessonType) && ($lesson->lesson_type_id == self::IMAGE)) {
            $lesson->image->delete();
        } else if (($lesson->lesson_type_id != $lessonType) && ($lesson->lesson_type_id == self::COMPRESSED)) {
            $lesson->compressed->delete();
        } else if (($lesson->lesson_type_id != $lessonType) && ($lesson->lesson_type_id == self::PDF)) {
            $lesson->pdf->delete();
        } else if (($lesson->lesson_type_id != $lessonType) && ($lesson->lesson_type_id == self::ACTIVITY)) {
            if ($lesson->activity)
                $lesson->activity->delete();
        } else if (($lesson->lesson_type_id != $lessonType) && ($lesson->lesson_type_id == self::READ)) {
            $lesson->read->delete();
        }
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
    public function multipleLessons(Request $request)
    {
        $data['courses'] = Course::all();
        $data['lessonsSearch'] = Lesson::query();
        $data['coursesSearch'] = null;

        $search = '';
        if ($request->search) {
            $search = $request->search;
            $data['lessonsSearch'] = $data['lessonsSearch']->where('title', 'LIKE', '%' . $search . '%');
            $data['coursesSearch'] = [];
            $data['lessonsSearch'] = $data['lessonsSearch']->get();
            foreach ($data['lessonsSearch'] as $key => $lessonSearch) {
                $data['coursesSearch'][$key] = Course::where('id', $lessonSearch->chapter->course_id)->first();
            }
        }
        // dd($data);

        return view('admin.lessons.multiple-lessons', $data);
    }
    public function editMultipleLesson($id)
    {

        $lesson = Lesson::where('id', $id)->first();
        $states = State::all();
        $lessonTypes = LessonType::all();
        // dd($lesson->compressed);
        return view('admin.lessons.edit-multiple-lesson', compact('lesson', 'states', 'lessonTypes'));
    }
    public function updateMultiple(Request $request, $id)
    {
        $lesson = Lesson::find($id);

        $fileName = '';
        $oldName = $lesson->title;

        $lesson->update([
            'state_id' => $request->state_id,
            'title' => $request->title,
            'instructions' => $request->instructions
        ]);

        if ($lesson->lesson_type_id == '1') {
            $video = $lesson->video;
            if ($request->updateVideo == 'url') {
                if ($video->type == 'video') {
                    Storage::delete('courses/lessons/video/' . $video->url);
                }
                $video->update([
                    'type' => $request->updateVideo,
                    'url' => $request->video_url
                ]);
            }
            if ($request->updateVideo == 'video') {
                $destinationPath = 'courses/lessons/video';
                if ($video->type == 'video') {
                    Storage::delete($destinationPath . '/' . $video->url);
                }
                $fileName = $this->saveStorege($request->file('video'), $destinationPath . '/');
                $video->update([
                    'type' => $request->updateVideo,
                    'url' => $fileName
                ]);
            }
        }
        if ($lesson->lesson_type_id == '2') {
            $image = $lesson->image;
            if ($request->updateImage == 'url') {
                if ($image->type == 'image') {
                    Storage::delete('courses/lessons/image/' . $image->image);
                }
                $image->update([
                    'type' => $request->updateImage,
                    'image' => $request->image_url
                ]);
            }
            if ($request->updateImage == 'image') {
                $destinationPath = 'courses/lessons/image';
                if ($image->type == 'image') {
                    Storage::delete($destinationPath . '/' . $image->image);
                }
                $fileName = $this->saveStorege($request->file('image'), $destinationPath . '/');
                $image->update([
                    'type' => $request->updateImage,
                    'image' => $fileName
                ]);
            }
        }
        if ($lesson->lesson_type_id == '3') {
            $zip = $lesson->compressed;
            if ($request->updateZip == 'url') {
                if ($zip->type == 'Zip') {
                    Storage::delete('courses/lessons/compressed/' . $zip->url);
                }
                $zip->update([
                    'type' => $request->updateZip,
                    'url' => $request->zip_url
                ]);
            }
            if ($request->updateZip == 'Zip') {
                $destinationPath = 'courses/lessons/compressed';
                if ($zip->type == 'Zip') {
                    Storage::delete($destinationPath . '/' . $zip->url);
                }
                $fileName = $this->saveStorege($request->file('zip'), $destinationPath . '/');
                $zip->update([
                    'type' => $request->updateZip,
                    'url' => $fileName
                ]);
            }
        }
        if ($lesson->lesson_type_id == '4') {
            $pdf = $lesson->pdf;

            if ($request->hasFile('pdf')) {
                $destinationPath = 'courses/lessons/pdf';
                Storage::delete($destinationPath . '/' . $pdf->url);
                $file = $request->file('pdf');
                $fileName = $this->saveStorege($file, $destinationPath . '/');
            } else {
                $fileName = $lesson->pdf->url;
            }

            if ($request->updatePdf == 'url') {
                $pdf->update([
                    'type' => $request->updatePdf,
                    'url' => $fileName
                ]);
            }
            if ($request->updatePdf == 'pdf') {
                $pdf->update([
                    'type' => $request->updatePdf,
                    'url' => $fileName
                ]);
            }
        }
        if ($lesson->lesson_type_id == '5') {
            $activity = $lesson->activity;
            $activity->update([
                'title' => $request->activity_name,
                'description' => $request->activity_description
            ]);
        }
        if ($lesson->lesson_type_id == '6') {
            $read = $lesson->read;
            $read->update([
                'content' => $request->content
            ]);
        }
        // if ($lesson->lesson_type_id == '1') {
        //     $videos = Video::where('')$lesson->video;
        // }
        $lessons = Lesson::where('title', $oldName)->where('lesson_type_id', $lesson->lesson_type_id)
            ->whereNotIn('id', [$id])->get();
        foreach ($lessons as $lesson) {
            $lesson->update([
                'state_id' => $request->state_id,
                'title' => $request->title,
                'instructions' => $request->instructions
            ]);
            if ($lesson->lesson_type_id == '1') {
                $video = $lesson->video;
                if ($request->updateVideo == 'url') {
                    $video->update([
                        'type' => $request->updateVideo,
                        'url' => $request->video_url
                    ]);
                }
                if ($request->updateVideo == 'video') {
                    $video->update([
                        'type' => $request->updateVideo,
                        'url' => $fileName
                    ]);
                }
            }
            if ($lesson->lesson_type_id == '2') {
                $image = $lesson->image;
                if ($request->updateImage == 'url') {

                    $image->update([
                        'type' => $request->updateImage,
                        'image' => $request->image_url
                    ]);
                }
                if ($request->updateImage == 'image') {
                    $image->update([
                        'type' => $request->updateImage,
                        'image' => $fileName
                    ]);
                }
            }
            if ($lesson->lesson_type_id == '3') {
                $zip = $lesson->compressed;
                if ($request->updateZip == 'url') {
                    $zip->update([
                        'type' => $request->updateZip,
                        'url' => $request->zip_url
                    ]);
                }
                if ($request->updateZip == 'Zip') {
                    $zip->update([
                        'type' => $request->updateZip,
                        'url' => $fileName
                    ]);
                }
            }
            if ($lesson->lesson_type_id == '4') {
                $pdf = $lesson->pdf;
                if ($request->updatePdf == 'url') {
                    $pdf->update([
                        'type' => $request->updatePdf,
                        'url' => $fileName
                    ]);
                }
                if ($request->updatePdf == 'pdf') {
                    $pdf->update([
                        'type' => $request->updatePdf,
                        'url' => $fileName
                    ]);
                }
            }
            if ($lesson->lesson_type_id == '5') {
                $activity = $lesson->activity;
                $activity->update([
                    'title' => $request->activity_name,
                    'description' => $request->activity_description
                ]);
            }
            if ($lesson->lesson_type_id == '6') {
                $read = $lesson->read;
                $read->update([
                    'content' => $request->content
                ]);
            }
        }

        return redirect()->route('multiple.lessons')->withSuccess('Se ha actualizado correctamente!');;
    }



    /**
     * Reindexa todas las posiciones de lecciones de un curso
     * asignando 1, 2, 3... en orden secuencial global.
     */
    public function reindexLessons(Course $course)
    {
        $this->reindexCourseLessons($course->id);
        $this->reindexCourseChapters($course->id);

        return response()->json([
            'success' => true,
            'message' => 'Lecciones reordenadas exitosamente',
        ]);
    }

    public function delete(Lesson $lesson)
    {
        $lesson->delete();

        return response()->json($lesson);
    }

    public function deleteResponse(Response $response)
    {
        $response->delete();

        $activity = Activity::where('id', $response->activity_id)->first();

        return response()->json($activity->lesson_id);
    }

    /**
     * Verifica curso por curso y asigna lecciones faltantes a estudiantes
     */
    public function assignNewLessonToStudents()
    {
        $courses = Course::with(['enlists', 'lessons'])->get();
        $totalAssigned = 0;
        $totalSkipped = 0;

        foreach ($courses as $course) {
            $courseAssigned = 0;
            $courseSkipped = 0;

            // Obtener todas las lecciones del curso
            $lessons = $course->lessons;
            
            // Obtener todos los estudiantes inscritos en el curso
            $enlists = $course->enlists;

            foreach ($enlists as $enlist) {
                foreach ($lessons as $lesson) {
                    // Verificar si el estudiante ya está afiliado a esta lección
                    $existingEnlistLesson = \App\Models\EnlistLesson::where('enlist_id', $enlist->id)
                        ->where('lesson_id', $lesson->id)
                        ->first();

                    if (!$existingEnlistLesson) {
                        // Crear la afiliación del estudiante a la lección faltante
                        \App\Models\EnlistLesson::create([
                            'enlist_id' => $enlist->id,
                            'lesson_id' => $lesson->id,
                            'status_lesson_id' => 2, // SIN_REALIZAR
                        ]);
                        $courseAssigned++;
                        $totalAssigned++;
                    } else {
                        $courseSkipped++;
                        $totalSkipped++;
                    }
                }
            }

            \Illuminate\Support\Facades\Log::info("Curso {$course->title}: {$courseAssigned} afiliaciones creadas, {$courseSkipped} ya existían");
        }

        return response()->json([
            'message' => 'Verificación y asignación de lecciones faltantes completada',
            'total_assigned' => $totalAssigned,
            'total_skipped' => $totalSkipped,
            'total_processed' => $totalAssigned + $totalSkipped
        ]);
    }
}
