<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Image;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Img;

class ResourceController extends Controller
{
    protected const ACTIVE = 1;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function data($query = null)
    {
        $resources = Resource::query()/* where('role_id', self::INSTRUCTOR) */;
        if ($query != 'null') {
            $resources = $resources->where('name', 'LIKE', '%' . $query . '%');
        }

        $resources = $resources->groupBy('id')->paginate(20);
        return response()->json([
            view('admin.resource.section.tcontent', compact('resources'))->render(),
            view('admin.resource.section.pagination', compact('resources'))->render(),
        ]);
    }

    public function getCategories(Request $request)
    {
        $categoriesQuery = Category::query();
        if ($request->term) {
            $categoriesQuery->where('name', 'LIKE', '%' . $request->term . '%');
        }
        $categories = $categoriesQuery->get()->map(function ($category) {
            return ['id' => $category->id, 'text' => $category->name];
        });

        return response()->json($categories);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        return response()->view('admin.resource.index');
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
            'user_id' => 'required',
            'course_id' => 'required',
            'state_id' => 'required|integer',
        ]);

        $resource = Resource::create([
            'name' => $request->name,
            'state_id' => $request->state_id,
        ]);

        $resource->users()->sync($request->user_id);
        $resource->courses()->sync($request->course_id);

        $this->saveImg($request, $resource);

        return response()->json([
            $resource,
            $resource->users(),
            $resource->courses()
        ]);
    }


    public function saveImg(Request $request, Resource $resource)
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
            Storage::putFileAs('courses/coverImg', new \Illuminate\Http\File($tempPath), $fileName);
            @unlink($tempPath);

            $className = get_class($resource);
            $haveImg = Image::where('imageable_id', $resource->id)->where('imageable_type', $className)->count();

            if ($haveImg != 0) {
                $img = Image::where('imageable_id', $resource->id)->where('imageable_type', $className)->first();
                $existingPath = 'courses/coverImg/' . $img->image;
                if (Storage::exists($existingPath)) {
                    Storage::delete($existingPath);
                    $img->delete();
                }
            }

            $imgUser = Image::create([
                'image' => $fileName,
                'imageable_id' => $resource->id,
                'imageable_type' => Resource::class,
                'type' => 'image',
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
    public function show(Resource $resource)
    {
        return response()->json([
            $resource,
            $resource->state,
            $resource->users,
            $resource->courses,
        ]);
    }

    public function showQr(Resource $resource)
    {
        return view('admin.resource.showQr', compact('resource'));
    }

    public function usersAll()
    {
        $users = User::where('state_id', self::ACTIVE)->get()->map(function (User $user) {
            return
                [
                    'id' => $user->id,
                    'full_name' => $user->full_name . ' ' . $user->role->name,

                ];
        });
        return response()->json($users);
    }


    public function coursesAll()
    {
        return response()->json(Course::where('state_id', self::ACTIVE)->get());
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Resource $resource)
    {

        $request->validate([
            'name' => 'required|string:250',
            'user_id' => 'required',
            'course_id' => 'required',
            'state_id' => 'required|integer',
        ]);

        $resource->update([
            'name' => $request->name,
            'state_id' => $request->state_id,
        ]);

        $resource->users()->sync($request->user_id);
        $resource->courses()->sync($request->course_id);

        $this->saveImg($request, $resource);

        return response()->json([
            $resource,
            $resource->state,
            $resource->users,
            $resource->courses,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete(Resource $resource)
    {
        $resource->delete();

        return response()->json($resource);
    }
}
