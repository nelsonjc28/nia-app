<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Subcategory;
use App\Models\Language;
use App\Models\State;
use App\Models\User;
use Img;
use App\Models\Image;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Calculation\TextData\Search;

class CourseController extends Controller
{
    protected const INSTRUCTOR = 2;
    protected const ACTIVE = 1;

    public function __construct()
    {
        $this->middleware('auth');
    }


    public function data($query = null)
    {
        /* $students = User::where('role_id', self::STUDENT);
        if ($query) {
            $students = $students->where('name', 'LIKE', '%' . $query . '%')
                ->orWhere('last_name', 'LIKE', '%' . $query . '%');
        }

        $students = $students->groupBy('id')->paginate(12);
        return response()->json([
            view('admin.student.section.tcontent', compact('students'))->render(),
            view('admin.student.section.pagination', compact('students'))->render(),
        ]); */
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {
        $coursesActive = Course::select(['id', 'state_id'])->where('state_id', self::ACTIVE)->count();
        $totalCourses = Course::select(['id'])->count();
        $courses = Course::query();
        $search = '';
        if ($request->search) {
            $search = $request->search;
            $courses = $courses->where('title', 'LIKE', '%' . $search . '%');
        }

        $courses = $courses->select(['id', 'user_id', 'title', 'created_at', 'state_id'])
            ->groupBy('id')->paginate(12);

        return response()->view('admin.course.index', compact('coursesActive', 'totalCourses', 'courses', 'search'));
    }

    public function create()
    {
        $users = User::select(['id', 'name', 'last_name'])->get();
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
            'detail' => json_encode($request->detail),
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
            $destinationPath = public_path('courses/coverImg/');
            $thumbnailImage = Img::make($image);
            $thumbnailImage->save($destinationPath . $fileName);
            $thumbnailImage->resize(400, 400);
            $thumbnailImage->save();
            $className = get_class($course);
            $haveImg = Image::where('imageable_id', $course->id)->where('imageable_type', $className)->count();

            if ($haveImg != 0) {
                $img = Image::where('imageable_id', $course->id)->where('imageable_type', $className)->first();

                unlink(public_path('courses/coverImg/' . $img->image));
                $img->delete();
            }

            $imgUser = Image::create([
                'image' => $fileName,
                'imageable_id' => $course->id,
                'imageable_type' => Course::class,
            ]);

            return $imgUser;
        }
    }

    public function edit(Course $course)
    {
        $users = User::select(['id', 'name', 'last_name'])->get();
        $states = State::get();
        $languages = Language::get();
        $categories =  Category::get();
        $subcategories =  Subcategory::get();
        return response()->view('admin.course.edit', compact('course', 'users', 'states', 'languages', 'categories', 'subcategories'));
    }

    public function update(Request $request, Course $course)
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

        $course->update([
            'title' => $request->title,
            'detail' => json_encode($request->detail),
            'state_id' => $request->state_id,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'user_id' => $request->user_id,
            'language_id' => $request->language_id,
            'short_detail' => $request->short_detail,
            'requirements' => $request->requirements,
            'includes_certificate' => $request->includes_certificate == 'on' ? true : false,
        ]);

        $imgInstructor = $this->saveImg($request, $course);

        return redirect()->route('course.edit', $course->id)->with('success','El registro a sido actualizado exitosamente');
    }

    public function delete(Course $course)
    {
        $course->delete();

        return redirect()->back();
    }
}
