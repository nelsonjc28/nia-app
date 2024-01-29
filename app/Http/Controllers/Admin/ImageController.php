<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupImage;
use App\Models\Image;
use Img;


class ImageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'group_id' => 'required|integer',
            'withWatermark' => 'required',
            'original' => 'required',
            'price' => 'required',
        ]);

        $groupImg = GroupImage::create([
            'group_id' => $request->group_id,
            'price' => $request->price

        ]);

        $this->createImageWithWatermark($groupImg, $request);
        $this->createImage($groupImg, $request);
        return response()->json($groupImg);
    }

    public function saveStorege($file, $path)
    {
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path($path);
        /* file_put_contents($destinationPath.'/'.$fileName, $file); */
        $file->move($destinationPath, $fileName);

        return $fileName;
    }

    public function createImageWithWatermark($groupImg, $request)
    {
        $fileName = '';

        if ($request->hasFile('withWatermark')) {
            $image = $request->file('withWatermark');
            $fileName = time() . 'WithWatermark.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('groups/image/');
            $thumbnailImage = Img::make($image);
            $thumbnailImage->save($destinationPath . $fileName);
            $thumbnailImage->resize(400, 400);
            $thumbnailImage->save();
        }

        Image::create([
            'type' => 'withWatermark',
            'image' => $fileName,
            'imageable_id' => $groupImg->id,
            'imageable_type' => get_class($groupImg),
        ]);
    }

    public function createImage($groupImg, $request)
    {
        $fileName = '';

        if ($request->hasFile('original')) {
            $image = $request->file('original');
            $fileName = time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('groups/image/');
            $thumbnailImage = Img::make($image);
            $thumbnailImage->save($destinationPath . $fileName);
            $thumbnailImage->resize(400, 400);
            $thumbnailImage->save();
        }

        Image::create([
            'type' => 'original',
            'image' => $fileName,
            'imageable_id' => $groupImg->id,
            'imageable_type' => get_class($groupImg),
        ]);
    }

    public function show(GroupImage $groupImage)
    {
        return response()->json([
            $groupImage,
            Image::where('imageable_type', get_class($groupImage))
                ->where('imageable_id', $groupImage->id)->get(),

        ]);
    }

    public function update(Request $request, GroupImage $groupImage)
    {

        $request->validate([
            'group_id' => 'required|integer',
            'withWatermark' => 'required',
            'original' => 'required',
            'price' => 'required',
        ]);

        $groupImage->price = $request->price;
        $groupImage->save();

        $this->deleteImg($groupImage);
        $this->createImageWithWatermark($groupImage, $request);
        $this->createImage($groupImage, $request);

        return response()->json($groupImage);
    }

    function deleteImg(GroupImage $groupImage)
    {
        Image::where('imageable_type', get_class($groupImage))
            ->where('imageable_id', $groupImage->id)->get()->each(function (Image $image) {
                $file_path = public_path('group/image/' . $image->image);
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
                $image->delete();
            });
    }

    public function delete(GroupImage $groupImage)
    {
        $groupImage->delete();

        $this->deleteImg($groupImage);

        return response()->json($groupImage);
    }
}
