<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Img;
use App\Models\Image;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class InstructorController extends Controller
{
    protected const INSTRUCTOR = 2;
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function data($query = null)
    {

        $instructors = User::where('role_id', self::INSTRUCTOR);
        if ($query != 'null') {
            $instructors = $instructors->where('name', 'LIKE', '%' . $query . '%')
                ->orWhere('last_name', 'LIKE', '%' . $query . '%');
        }

        $instructors = $instructors->groupBy('id')->paginate(20);
        return response()->json([
            view('admin.instructor.section.tcontent', compact('instructors'))->render(),
            view('admin.instructor.section.pagination', compact('instructors'))->render(),
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        return response()->view('admin.instructor.index');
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
            'email' => 'required|string|unique:users',
            'password' => 'required|string|unique:users',
        ]);

        $instructor = User::create([
            'name' => $request->name,
            'last_name' => $request->last_name,
            'role_id' => self::INSTRUCTOR,
            'state_id' => $request->state_id,
            'gender_id' => $request->gender_id,
            'cell_phone' => $request->cell_phone ? $request->cell_phone : null,
            'email' => $request->email,
            'can_download' => $request->can_download ? 1 : 0,
            'password' => bcrypt($request->password),
        ]);

        $imgInstructor = $this->saveImg($request, $instructor);

        return response()->json([
            $instructor,
            $instructor->state,
            $instructor->gender,
            $instructor->image,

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
            'email' => 'required|string',
        ]);

        $user->update([
            'name' => $request->name,
            'last_name' => $request->last_name,
            'role_id' => self::INSTRUCTOR,
            'state_id' => $request->state_id,
            'gender_id' => $request->gender_id,
            'cell_phone' => $request->cell_phone ? $request->cell_phone : null,
            'email' => $request->email,
            'can_download' => $request->can_download ? 1 : 0,
            'password' => $request->password ? bcrypt($request->password) : $user->password,
        ]);

        $imgInstructor = $this->saveImg($request, $user);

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
