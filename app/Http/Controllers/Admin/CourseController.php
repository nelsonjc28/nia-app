<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Compressed;
use App\Models\Course;
use App\Models\Certificate;
use App\Models\Enlist;
use App\Models\EnlistLesson;
use App\Models\Subcategory;
use App\Models\Language;
use App\Models\State;
use App\Models\User;
use Img;
use App\Models\Image;
use App\Models\Lesson;
use App\Models\LessonType;
use App\Models\Pdf;
use App\Models\Read;
use App\Models\Response;
use App\Models\ResponseType;
use App\Models\Video;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    protected const INSTRUCTOR = 2;
    protected const ACTIVE = 1;
    protected const VIDEO = 1;
    protected const IMAGE = 2;
    protected const COMPRESSED = 3;
    protected const PDF = 4;
    protected const ACTIVITY = 5;
    protected const READ = 6;

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request, $instructor_id = false)
    {
        $coursesActive = Course::select(['id', 'state_id'])->where('state_id', self::ACTIVE)->count();
        $totalCourses = Course::select(['id'])->count();
        $courses = Course::query();

        if (Auth::user()->role_id != 1) {
            $courses = $courses->where('user_id', Auth::user()->id);
        }
        if ($instructor_id != false) {
            $courses = $courses->where('user_id', $instructor_id);
            $coursesActive = Course::select(['id', 'state_id'])->where('state_id', self::ACTIVE)->where('user_id', $instructor_id)->count();
            $totalCourses = Course::select(['id'])->where('user_id', $instructor_id)->count();
        }

        $search = '';
        if ($request->search) {
            $search = $request->search;
            $courses = $courses->where('title', 'LIKE', '%' . $search . '%');
        }
        $courses = $courses->select(['id', 'user_id', 'title', 'created_at', 'state_id'])->orderBy('state_id', 'asc')->with('enlists')->get();
        
        


        return response()->view('admin.course.index', compact('coursesActive', 'totalCourses', 'courses', 'search'));
    }
    
    public function suscritos(Request $request, $id)
    {   
        if ($request['search']) {
            $data['search'] = request()->query('search');

            $users = User::where('name', 'LIKE', '%'. $request['search'] .'%')->orWhere('last_name', 'LIKE', $request['search'] .'%')->pluck('id');
            
            $data['suscritos'] = Enlist::where('course_id', $id)->whereIn('user_id', $users)->get();
            
            $data['course'] = Course::where('id', $id)->first();
            
            
            $data['students'] = User::whereIn('id', $users)->get();
                
            
            
            $data['chapters'] = Chapter::where('course_id', $id)->get();
            $data['lessons'] = [];
            $data['total_lessons'] = [];
            foreach ($data['chapters'] as $key => $chapter) {
                $data['lessons'][] = Lesson::where('chapter_id', $chapter['id'])->get();
                $data['total_lessons'][] = count(Lesson::where('chapter_id', $chapter['id'])->get());
                
            }
            $data['lessons_by_enlist'] = array_sum($data['total_lessons']);
            
            $data['completed_lessons'] = [];
            $data['total_completed_lessons'] = [];
            foreach ($data['suscritos'] as $key => $enlist) {
                
                    $data['completed_lessons'][$key ] = EnlistLesson::where('enlist_id', $enlist->id)->where('status_lesson_id', '1')->get();
                    $data['total_completed_lessons'][$key] = count(EnlistLesson::where('enlist_id', $enlist->id)->get());
                
            }

        } else {
            $data['search'] = null;

            $data['suscritos'] = Enlist::where('course_id', $id)->orderBy('created_at', 'desc')->get();
            $data['course'] = Course::where('id', $id)->first();
            $data['students'] = [];
            foreach ($data['suscritos'] as $suscrito) {
                $data['students'][] = User::where('id', $suscrito->user_id)->get();
            }
            
            $data['chapters'] = Chapter::where('course_id', $id)->get();
            $data['lessons'] = [];
            $data['total_lessons'] = [];
            foreach ($data['chapters'] as $key => $chapter) {
                $data['lessons'][] = Lesson::where('chapter_id', $chapter['id'])->get();
                $data['total_lessons'][] = count(Lesson::where('chapter_id', $chapter['id'])->get());
                
            }
            $data['lessons_by_enlist'] = array_sum($data['total_lessons']);
            
            $data['completed_lessons'] = [];
            $data['total_completed_lessons'] = [];
            foreach ($data['suscritos'] as $enlist) {
                $data['completed_lessons'][] = EnlistLesson::where('enlist_id', $enlist->id)->where('status_lesson_id', '1')->get();
                $data['total_completed_lessons'][] = count(EnlistLesson::where('enlist_id', $enlist->id)->get());
            }
        }

        
        // dd(($data['suscritos']));
        return view('admin.course.suscritos', $data);


    }

    public function changeStatus($id)
    {
        // dd($id);
        $course = Course::where('id', $id)->first();
        if ($course->state_id == 1) {
            $course->update([
                'state_id' => '2'
            ]
            );
        } else {
            $course->update([
                'state_id' => '1'
            ]
            );
        }
        return redirect('/course');
    }

    public function coursesAll()
    {
        return Course::select(['id', 'state_id', 'title'])->where('state_id', self::ACTIVE)->get();
    }

    public function create()
    {
        $users = User::select(['id', 'name', 'last_name', 'role_id'])->where('role_id', self::INSTRUCTOR)->get();
        $states = State::get();
        $languages = Language::get();
        $categories =  Category::get();
        $subcategories =  Subcategory::get();
        return response()->view('admin.course.create', compact('users', 'states', 'languages', 'categories', 'subcategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string:250',
            'detail' => 'required',
            'state_id' => 'required|integer',
            'category_id' => 'required|integer',
            'subcategory_id' => 'required|integer',
            'user_id' => 'required|integer',
            'language_id' => 'required|integer',
            'short_detail' => 'required|string',
            'requirements' => 'required|string',
        ]);

        $course = Course::create([
            'title' => $request->title,
            'detail' => $request->detail,
            'state_id' => $request->state_id,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'user_id' => $request->user_id,
            'language_id' => $request->language_id,
            'short_detail' => $request->short_detail,
            'requirements' => $request->requirements,
            'includes_certificate' => $request->includes_certificate == 'on' ? true : false,

        ]);

        $this->saveImg($request, $course);

        return redirect()->route('course');
    }

    public function saveImg(Request $request, Course $course)
    {
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = time() . '.' . $image->getClientOriginalExtension();
            $thumbnailImage = Img::make($image);
            $tempPath = storage_path('app/temp/' . $fileName);
            if (!File::isDirectory(dirname($tempPath))) {
                File::makeDirectory(dirname($tempPath), 0755, true);
            }
            $thumbnailImage->save($tempPath);
            Storage::putFileAs('courses/coverImg', new \Illuminate\Http\File($tempPath), $fileName);
            @unlink($tempPath);

            $className = get_class($course);
            $haveImg = Image::where('imageable_id', $course->id)->where('imageable_type', $className)->count();

            if ($haveImg != 0) {
                $img = Image::where('imageable_id', $course->id)->where('imageable_type', $className)->first();
                $existingPath = 'courses/coverImg/' . $img->image;
                if (Storage::exists($existingPath)) {
                    Storage::delete($existingPath);
                    $img->delete();
                }
            }

            $imgUser = Image::create([
                'image' => $fileName,
                'imageable_id' => $course->id,
                'imageable_type' => Course::class,
                'type' => 'image',
            ]);

            return $imgUser;
        }
    }

    public function edit(Course $course)
    {
        $users = User::select(['id', 'name', 'last_name', 'role_id'])->where('role_id', self::INSTRUCTOR)->get();
        $states = State::get();
        $languages = Language::get();
        $categories =  Category::get();
        $subcategories =  Subcategory::get();
        $lessonTypes = LessonType::get();
        $responseTypes = ResponseType::get();

        return response()->view('admin.course.edit', compact('course', 'users', 'states', 'languages', 'categories', 'subcategories', 'lessonTypes', 'responseTypes'));
    }

    public function update(Request $request, Course $course)
    {

        $request->validate([
            'title' => 'required|string:250',
            'detail' => 'required',
            'state_id' => 'required|integer',
            'category_id' => 'required|integer',
            'subcategory_id' => 'required|integer',
            'language_id' => 'required|integer',
            'short_detail' => 'required|string',
            'requirements' => 'required|string',
        ]);


        $course->update([
            'title' => $request->title,
            'detail' => $request->detail,
            'state_id' => $request->state_id,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'user_id' => $request->user_id ? $request->user_id : $course->user_id,
            'language_id' => $request->language_id,
            'short_detail' => $request->short_detail,
            'requirements' => $request->requirements,
            'includes_certificate' => $request->includes_certificate == 'on' ? true : false,
        ]);

        $imgInstructor = $this->saveImg($request, $course);

        return redirect()->route('course.edit', $course->id)->with('success', 'El registro a sido actualizado exitosamente');
    }

    public function copy(Course $course)
    {
        ini_set('max_execution_time', -1);
        $courseCopy = Course::create([
            'state_id' => $course->state_id,
            'category_id' => $course->category_id,
            'subcategory_id' => $course->subcategory_id,
            'user_id' => $course->user_id,
            'language_id' => $course->language_id,
            'title' => $course->title . ' - copia',
            'short_detail' => $course->short_detail,
            'requirements' => $course->requirements,
            'detail' => $course->detail,
            'includes_certificate' => $course->includes_certificate
        ]);

        $this->imgCopy($courseCopy->id, $course->image);
        $this->chaptersCopy($courseCopy->id, $course->chapters);

        return redirect()->route('course')->with('success', 'El curso a sido copiado exitosamente');
    }

    public function imgCopy($id, Image $image)
    {
        Image::create([
            'image' => $image->image,
            'type' => $image->type,
            'imageable_id' => $id,
            'imageable_type' => $image->imageable_type,
        ]);
    }

    public function chaptersCopy($id, $chapters)
    {
        $chapters->each(function (Chapter $chapter) use ($id) {
            $chapterCopy = Chapter::create([
                'state_id' => $chapter->state_id,
                'course_id' => $id,
                'name' => $chapter->name,
                'position' => $chapter->position
            ]);
            $lessons = Lesson::where('chapter_id',$chapter->id)->orderBy('position','ASC')->get();
            $this->lessonsCopy($chapterCopy->id, $lessons);
        });
    }

    public function lessonsCopy($id, $lessons)
    {
        $lessons->each(function (Lesson $lesson) use ($id) {
            $lessonCopy = Lesson::create([
                'state_id' => $lesson->state_id,
                'chapter_id' => $id,
                'lesson_type_id' => $lesson->lesson_type_id,
                'title' => $lesson->title,
                'instructions'  => $lesson->instructions,
            ]);
            $methodName = $this->typeLesson($lesson->lesson_type_id);
            $this->$methodName($lessonCopy->id, $lesson);
        });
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

    public function createVideo($id, Lesson $lesson)
    {
        $video = $lesson->video;
        Video::create([
            'type' => $video->type,
            'url' => $video->url,
            'videoable_id' => $id,
            'videoable_type' => get_class($lesson),
        ]);
    }

    public function createPdf($id, Lesson $lesson)
    {
        $pdf = $lesson->pdf;
        if ($pdf) {
            Pdf::create([
                'type' => $pdf->type,
                'url' => $pdf->url,
                'pdfable_id' => $id,
                'pdfable_type' => get_class($lesson),
            ]);
        }
    }

    public function createCompressed($id, Lesson $lesson)
    {
        $compressed = $lesson->compressed;
        /* dd($compressed); */
        if ($compressed) {
            Compressed::create([
                'type' => $compressed->type,
                'url' => $compressed->url,
                'compressedable_id' => $id,
                'compressedable_type' => get_class($lesson),
            ]);
        }
    }

    public function createRead($id, Lesson $lesson)
    {
        $read = $lesson->read;
        if ($read) {
            Read::create([
                'content' => $read->content,
                'readable_id' => $id,
                'readable_type' => get_class($lesson),
            ]);
        }
    }

    public function createActivity($id, Lesson $lesson)
    {
        $act = $lesson->activity;
        if ($act) {

            $activity = Activity::create([
                'title' => $act->title,
                'description' => $act->description,
                'activity_type_id' => $act->activity_type_id,
                'lesson_id' => $id,
            ]);
            if ($act->activity_type_id == 2) {
                $this->createSelectMultiple($activity->id, $act);
            }
        }
    }

    public function createSelectMultiple($id, Activity $activity)
    {
        $response = $activity->response;
        if ($response) {
            Response::create([
                'question' => $response->question,
                'activity_id' => $id,
                'response_type_id' => $response->response_type_id,
                'option_a' => $response->option_a,
                'option_b' => $response->option_b,
                'option_c' => $response->option_c,
                'option_d' => $response->option_d,
            ]);
        }
    }


    public function createImage($id, Lesson $lesson)
    {
        $img = $lesson->image;
        if ($img) {
            Image::create([
                'type' => $img->type,
                'image' => $img->image,
                'imageable_id' => $id,
                'imageable_type' => get_class($lesson),
            ]);
        }
    }

    public function delete(Course $course)
    {
        $course->delete();

        return redirect()->back();
    }

    public function myCourses()
    {
        $categories = Category::select(['id', 'icon', 'name'])->get();
        $enlists = Enlist::where('user_id', Auth::user()->id)
            ->whereHas('course')
            ->get();

        return response()->view('student.myCourses.index', compact('enlists', 'categories'));
    }
}
