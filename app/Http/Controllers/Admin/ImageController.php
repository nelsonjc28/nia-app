<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupImage;
use App\Models\Image;
use Img;
use Illuminate\Support\Facades\File;



class ImageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'group_id' => 'required|integer',
            'file' => 'required',
        ]);
        foreach ($request->file('file') as $key => $file) {

            $groupImg = GroupImage::create([
                'group_id' => $request->group_id,
                'price' => 0

            ]);
            $this->createImage($groupImg, $file, $key);
        }
        return response()->json($request);
    }

    public function saveStorege($file, $path)
    {
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path($path);
        /* file_put_contents($destinationPath.'/'.$fileName, $file); */
        $file->move($destinationPath, $fileName);

        return $fileName;
    }

    public function createImageWithWatermark($groupImg, $request, $key)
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

    public function createImage($groupImg, $request, $key)
    {
        $fileName = '';

        /*  dd($request); */
        /* if ($request->hasFile('file')) { */
        $image = $request;
        $fileName = time() . '-' . $key . '.' . $image->getClientOriginalExtension();
        $destinationPath = public_path('groups/image/');
        $thumbnailImage = Img::make($image);
        $thumbnailImage->save($destinationPath . $fileName);
        /* $thumbnailImage->resize(400, 400); */
        $thumbnailImage->save();
        /* } */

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

    public function files()
    {
        $rutaCarpetaPublica = public_path() . '/groups';

        $archivos = File::directories($rutaCarpetaPublica);

        foreach ($archivos as $archivo) {
              
              $directoryArr = explode('/', $archivo);
              $directoryArr = explode('\\',end($directoryArr));
            $directory = end($directoryArr);
            dump($directory);
                /* echo  end($directory) . "<br>"*/;
            if ($this->consultGroups($directory) == 0) {

                $group = Group::create([
                    'name' => $directory,
                ]);

                $files = File::files($rutaCarpetaPublica . '/' . $directory);

                foreach ($files as $file) {

                    $groupImg = GroupImage::create([
                        'group_id' => $group->id,
                        'price' => 0

                    ]);

                    Image::create([
                        'type' => 'original',
                        'image' => $file->getFilename(),
                        'imageable_id' => $groupImg->id,
                        'imageable_type' => get_class($groupImg),
                    ]);
                }
            } else {

                $group = Group::where('name', $directory)->first();
                if($group->name == 'NIDO'){
                    dump($group);

                }

                $arrGroupImg = GroupImage::where('group_id', $group->id)->pluck('id');

            
                $files = File::files($rutaCarpetaPublica . '/' . $directory);

                foreach ($files as $file) {
                    $countImg = Image::where('image', $file->getFilename())->whereIn('imageable_id', $arrGroupImg)->where('imageable_type', GroupImage::class)->first();
                    if($group->name == 'NIDO'){
                        dump($countImg);
                    }
                    

                    if ($countImg == null) {
                        $groupImg = GroupImage::create([
                            'group_id' => $group->id,
                            'price' => 0

                        ]);
                        Image::create([
                            'type' => 'original',
                            'image' => $file->getFilename(),
                            'imageable_id' => $groupImg->id,
                            'imageable_type' => get_class($groupImg),
                        ]);
                    }
                }
            }
        }
       /*  return redirect()->route('group') */;
    }

    public function consultGroups(string $groupName)
    {
        return Group::where('name', $groupName)->count();
    }

    /* public function files()
    {
        $rutaCarpetaPublica = public_path();

        $archivos = File::files($rutaCarpetaPublica);

        foreach ($archivos as $archivo) {
            echo $archivo->getFilename() . "<br>";
        }
    } */
}
