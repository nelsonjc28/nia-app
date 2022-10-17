<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Img;
use App\Models\Image;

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
        if ($query) {
            $instructors = $instructors->where('name', 'LIKE', '%' . $query . '%')
                ->where('last_name', 'LIKE', '%' . $query . '%');
        }

        $instructors = $instructors->groupBy('id')->paginate(2);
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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
            $destinationPath = public_path('profile/');
            $thumbnailImage = Img::make($image);
            $thumbnailImage->save($destinationPath . $fileName);
            $thumbnailImage->resize(400, 400);
            $thumbnailImage->save();
            $className = get_class($user);
            $haveImg = Image::where('imageable_id', $user->id)->where('imageable_type', $className)->count();

            if ($haveImg != 0) {
                $img = Image::where('imageable_id', $user->id)->where('imageable_type', $className)->first();

                unlink(public_path('profile/' . $img->image));
                $img->delete();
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
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
