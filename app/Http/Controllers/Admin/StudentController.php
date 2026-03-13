<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Enlist;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Img;
use App\Models\Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    protected const STUDENT = 3;
    protected const INSTRUCTOR = 2;
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function data($category_id = null,$subcategory_id = null)
    {
        $students = User::where('role_id', self::STUDENT);
        if ($category_id) {
            $students = $students->where('category_id', $category_id);
        }

        if ($subcategory_id) {
            $students = $students->where('subcategory_id', $subcategory_id);
        }

        if (Auth::user()->role_id == self::INSTRUCTOR) {
            $students = $students->whereIn('id', $this->getUserEnlist());
        }

        $students = $students->groupBy('id')->paginate(20);
        foreach ($students as $key => $student) {
            $student->total_enlists = count(Enlist::where('user_id', $student->id)->get());
        }
        // return response()->json($students);

        return response()->json([
            view('admin.student.section.tcontent', compact('students'))->render(),
            view('admin.student.section.pagination', compact('students'))->render(),
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        $students = User::where('role_id', self::STUDENT);

        if (Auth::user()->role_id == self::INSTRUCTOR) {
            $students = $students->whereIn('id', $this->getUserEnlist());
        }

        $students = $students->get();
        foreach ($students as $key => $student) {
            $student->total_enlists = count(Enlist::where('user_id', $student->id)->get());
        }
        $categories = Category::select('id','name')->get();

        return response()->view('admin.student.index', compact('students','categories'));
    }

    public function getCourses()
    {
        return Course::where('user_id', Auth::user()->id)->pluck('id');
    }

    public function getUserEnlist()
    {
        return Enlist::whereIn('course_id', $this->getCourses())->pluck('user_id');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string:250',
            'last_name' => 'required|string|max:250',
            'state_id' => 'required|integer',
            'gender_id' => 'required|integer',
            'category_id' => 'required|integer',
            'subcategory_id' => 'required|integer',
            'email' => 'required|string|unique:users',
            'password' => 'required|string|unique:users',
        ]);

        $student = User::create([
            'name' => $request->name,
            'last_name' => $request->last_name,
            'role_id' => self::STUDENT,
            'state_id' => $request->state_id,
            'gender_id' => $request->gender_id,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'cell_phone' => $request->cell_phone ? $request->cell_phone : null,
            'email' => $request->email,
            'can_download' => $request->can_download ? 1 : 0,
            'password' => bcrypt($request->password),
        ]);

        $imgstudent = $this->saveImg($request, $student);

        return response()->json([
            $student,
            $student->state,
            $student->gender,
            $student->image,

        ]);
    }

    public function saveImg(Request $request, User $user)
    {
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = time() . '.' . $image->getClientOriginalExtension();
            $thumbnailImage = Img::make($image);
            $thumbnailImage->resize(400, 400);
            $tempPath = storage_path('app/temp/' . $fileName);
            if (!File::isDirectory(dirname($tempPath))) {
                File::makeDirectory(dirname($tempPath), 0755, true);
            }
            $thumbnailImage->save($tempPath);
            Storage::putFileAs('profile', new \Illuminate\Http\File($tempPath), $fileName);
            @unlink($tempPath);

            $className = get_class($user);
            $haveImg = Image::where('imageable_id', $user->id)->where('imageable_type', $className)->count();

            if ($haveImg != 0) {
                $img = Image::where('imageable_id', $user->id)->where('imageable_type', $className)->first();
                $existingPath = 'profile/' . $img->image;
                if (Storage::exists($existingPath)) {
                    Storage::delete($existingPath);
                    $img->delete();
                }
            }

            $imgUser = Image::create([
                'image' => $fileName,
                'imageable_id' => $user->id,
                'imageable_type' => User::class,
            ]);

            return $imgUser;
        }
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        return response()->json([
            $user,
            $user->state,
            $user->gender,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {

        $request->validate([
            'name' => 'required|string:250',
            'last_name' => 'required|string|max:250',
            'state_id' => 'required|integer',
            'gender_id' => 'required|integer',
            'category_id' => 'required|integer',
            'subcategory_id' => 'required|integer',
            'email' => 'required|string',
        ]);

        $user->update([
            'name' => $request->name,
            'last_name' => $request->last_name,
            'state_id' => $request->state_id,
            'gender_id' => $request->gender_id,
            'cell_phone' => $request->cell_phone ? $request->cell_phone : null,
            'email' => $request->email,
            'can_download' => $request->can_download ? 1 : 0,
            'password' => $request->password ? bcrypt($request->password) : $user->password,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
        ]);

        $imgstudent = $this->saveImg($request, $user);

        return response()->json([
            $user,
            $user->state,
            $user->gender,
            $user->image,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete(User $user)
    {
        $user->delete();

        return response()->json($user);
    }
}
