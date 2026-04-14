<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupImage;
use App\Models\Image;
use Img;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Support\BucketFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;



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
        $path = rtrim($path, '/');
        Storage::putFileAs($path, $file, $fileName);

        return $fileName;
    }

    public function createImageWithWatermark($groupImg, $request, $key)
    {
        $fileName = '';

        if ($request->hasFile('withWatermark')) {
            $image = $request->file('withWatermark');
            $fileName = time() . 'WithWatermark.' . $image->getClientOriginalExtension();
            $thumbnailImage = Img::make($image);
            $thumbnailImage->resize(400, 400);
            $tempPath = storage_path('app/temp/' . $fileName);
            if (!File::isDirectory(dirname($tempPath))) {
                File::makeDirectory(dirname($tempPath), 0755, true);
            }
            $thumbnailImage->save($tempPath);
            Storage::putFileAs('groups/image', new \Illuminate\Http\File($tempPath), $fileName);
            @unlink($tempPath);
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
        $storagePath = 'groups/' . $groupImg->group->name;
        $thumbnailImage = Img::make($image);
        $tempPath = storage_path('app/temp/' . $fileName);
        if (!File::isDirectory(dirname($tempPath))) {
            File::makeDirectory(dirname($tempPath), 0755, true);
        }
        $thumbnailImage->save($tempPath);
        Storage::putFileAs($storagePath, new \Illuminate\Http\File($tempPath), $fileName);
        @unlink($tempPath);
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
        $storagePath = 'groups/' . $groupImage->group->name;

        Image::where('imageable_type', get_class($groupImage))
            ->where('imageable_id', $groupImage->id)->get()->each(function (Image $image) use ($groupImage, $storagePath) {
                $path = $storagePath . '/' . $image->image;
                if (Storage::exists($path)) {
                    Storage::delete($path);
                }
                $image->delete();
            });
    }

    public function delete(GroupImage $groupImage)
    {
        $this->deleteImg($groupImage);

        $groupImage->delete();
        return response()->json($groupImage);
    }

    /**
     * Sirve una imagen de grupo desde Storage (o public/groups legacy) para <img src> con usuario autenticado.
     */
    public function serveFile(Image $image): StreamedResponse|\Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        abort_unless($image->imageable_type === GroupImage::class, 404);
        $image->loadMissing('imageable.group');
        $group = $image->imageable->group ?? null;
        if ($group === null) {
            abort(404);
        }

        $storagePath = 'groups/' . $group->name . '/' . $image->image;
        $resolved = BucketFileResponse::resolvePath($storagePath);

        if ($resolved !== null) {
            $mime = BucketFileResponse::mimeType($resolved);
            $safeName = str_replace(["\r", "\n", '"'], '', basename($image->image));

            return response()->stream(function () use ($resolved) {
                $stream = Storage::readStream($resolved);
                try {
                    fpassthru($stream);
                } finally {
                    if (is_resource($stream)) {
                        fclose($stream);
                    }
                }
            }, 200, [
                'Content-Type' => $mime,
                'Content-Disposition' => 'inline; filename="'.$safeName.'"',
            ]);
        }

        $legacy = public_path($storagePath);
        if (is_file($legacy)) {
            return response()->file($legacy);
        }

        abort(404);
    }

    public function files()
    {
        $directories = Storage::directories('groups');

        foreach ($directories as $archivo) {
            $directoryArr = explode('/', $archivo);
            $directory = end($directoryArr);
                /* echo  end($directory) . "<br>"*/;
            if ($this->consultGroups($directory) == 0) {

                $group = Group::create([
                    'name' => $directory,
                ]);

                $files = Storage::files('groups/' . $directory);

                foreach ($files as $filePath) {
                    $filename = basename($filePath);
                    $groupImg = GroupImage::create([
                        'group_id' => $group->id,
                        'price' => 0

                    ]);

                    Image::create([
                        'type' => 'original',
                        'image' => $filename,
                        'imageable_id' => $groupImg->id,
                        'imageable_type' => get_class($groupImg),
                    ]);
                }
            } else {

                $group = Group::where('name', $directory)->first();
                $arrGroupImg = GroupImage::where('group_id', $group->id)->pluck('id');
                $files = Storage::files('groups/' . $directory);

                foreach ($files as $filePath) {
                    $filename = basename($filePath);
                    $countImg = Image::where('image', $filename)->whereIn('imageable_id', $arrGroupImg)->where('imageable_type', GroupImage::class)->count();

                    if ($countImg == 0) {
                        $groupImg = GroupImage::create([
                            'group_id' => $group->id,
                            'price' => 0

                        ]);
                        Image::create([
                            'type' => 'original',
                            'image' => $filename,
                            'imageable_id' => $groupImg->id,
                            'imageable_type' => get_class($groupImg),
                        ]);
                    }
                }
            }
        }
        return redirect()->route('group');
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
