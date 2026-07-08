<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupImage;
use App\Models\Image;
use Img;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Support\BucketFileResponse;
use App\Support\GroupContentCache;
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

        GroupContentCache::bump();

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
            Storage::putFileAs(rtrim((string) config('filesystems.groups_path'), '/').'/image', new \Illuminate\Http\File($tempPath), $fileName);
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
        $groupImg->loadMissing('group');
        $image = $request;
        $extension = $image->getClientOriginalExtension();
        $fileName = time().'-'.$key.'.'.$extension;
        $thumbFileName = 'thumb_'.$fileName;
        $storagePath = rtrim((string) config('filesystems.groups_path'), '/').'/'.$groupImg->group->name;

        if (! File::isDirectory(storage_path('app/temp'))) {
            File::makeDirectory(storage_path('app/temp'), 0755, true);
        }

        $tempPath = storage_path('app/temp/'.$fileName);
        $thumbTempPath = storage_path('app/temp/'.$thumbFileName);

        $originalImage = Img::make($image);
        $originalImage->save($tempPath);
        Storage::putFileAs($storagePath, new \Illuminate\Http\File($tempPath), $fileName);

        $thumbImage = Img::make($image);
        $thumbImage->resize(400, 400, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });
        $thumbImage->save($thumbTempPath, 80);
        Storage::putFileAs($storagePath, new \Illuminate\Http\File($thumbTempPath), $thumbFileName);

        @unlink($tempPath);
        @unlink($thumbTempPath);

        Image::create([
            'type' => 'original',
            'image' => $fileName,
            'thumbnail' => $thumbFileName,
            'object_key' => $storagePath.'/'.$fileName,
            'thumbnail_object_key' => $storagePath.'/'.$thumbFileName,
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

        GroupContentCache::bump();

        return response()->json($groupImage);
    }

    function deleteImg(GroupImage $groupImage)
    {
        $groupImage->loadMissing('group');
        $storagePath = rtrim((string) config('filesystems.groups_path'), '/').'/'.$groupImage->group->name;

        Image::where('imageable_type', get_class($groupImage))
            ->where('imageable_id', $groupImage->id)->get()->each(function (Image $image) use ($groupImage, $storagePath) {
                $filenames = array_filter([$image->image, $image->thumbnail]);
                foreach ($filenames as $filename) {
                    $relative = $groupImage->group->name.'/'.$filename;
                    $candidates = array_unique([
                        $storagePath.'/'.$filename,
                        'groups/'.$relative,
                    ]);
                    foreach ($candidates as $path) {
                        if (Storage::exists($path)) {
                            Storage::delete($path);
                            break;
                        }
                    }
                }
                $image->delete();
            });
    }

    public function delete(GroupImage $groupImage)
    {
        $groupId = $groupImage->group_id;
        $groupName = $groupImage->group->name;

        $this->deleteImg($groupImage);
        $groupImage->delete();

        $this->removeGroupFolderFromDiskIfEmpty($groupId, $groupName);

        GroupContentCache::bump();

        return response()->json($groupImage);
    }

    /**
     * Si ya no queda ningún group_image para ese grupo, borra el prefijo en el bucket
     * (public/groups/… y legacy groups/…) igual que al borrar el grupo entero.
     */
    private function removeGroupFolderFromDiskIfEmpty(int $groupId, string $groupName): void
    {
        if (GroupImage::where('group_id', $groupId)->exists()) {
            return;
        }

        $safe = $this->sanitizeGroupFolderNameForStorage($groupName);
        if ($safe === '') {
            return;
        }

        $disk = Storage::disk(config('filesystems.default'));
        $canonical = rtrim((string) config('filesystems.groups_path'), '/').'/'.$safe;
        $legacyRoot = 'groups/'.$safe;

        foreach (array_unique([$canonical, $legacyRoot]) as $prefix) {
            try {
                $disk->deleteDirectory($prefix);
            } catch (\Throwable $e) {
                Log::warning('No se pudo borrar carpeta de grupo vacía en Storage', [
                    'prefix' => $prefix,
                    'message' => $e->getMessage(),
                ]);
            }
        }
    }

    private function sanitizeGroupFolderNameForStorage(string $name): string
    {
        $trimmed = trim(str_replace(['..', "\0"], '', $name));

        return trim(str_replace('\\', '/', $trimmed), '/');
    }

    /**
     * Sirve una imagen de grupo desde Storage (o public/groups legacy) para <img src> con usuario autenticado.
     */
    public function serveFile(Image $image): StreamedResponse|\Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        abort_unless($image->imageable_type === GroupImage::class, 404);
        $image->loadMissing('imageable.group');
        $group = $image->imageable?->group ?? null;
        if ($group === null) {
            abort(404);
        }

        $storagePath = rtrim((string) config('filesystems.groups_path'), '/').'/'.$group->name.'/'.$image->image;
        $resolved = BucketFileResponse::resolvePath($storagePath);

        if ($resolved !== null) {
            $stream = null;
            try {
                $stream = Storage::readStream($resolved);
                if (! is_resource($stream)) {
                    throw new \RuntimeException('Storage::readStream did not return a resource');
                }
            } catch (\Throwable $e) {
                if (is_resource($stream)) {
                    \fclose($stream);
                    $stream = null;
                }
                Log::warning('serveFile: cannot open stream from storage', [
                    'resolved' => $resolved,
                    'message' => $e->getMessage(),
                ]);
            }

            if (is_resource($stream)) {
                $mime = BucketFileResponse::mimeType($resolved);
                $safeName = str_replace(["\r", "\n", '"'], '', basename($image->image));

                return response()->stream(function () use ($stream) {
                    $out = \fopen('php://output', 'wb');
                    try {
                        if ($out === false) {
                            throw new \RuntimeException('Cannot open php://output');
                        }
                        \stream_copy_to_stream($stream, $out);
                    } finally {
                        if (\is_resource($out)) {
                            \fclose($out);
                        }
                        if (\is_resource($stream)) {
                            \fclose($stream);
                        }
                    }
                }, 200, [
                    'Content-Type' => $mime,
                    'Content-Disposition' => 'inline; filename="'.$safeName.'"',
                    'Cache-Control' => 'private, max-age=3600',
                ]);
            }
        }

        $legacy = public_path('groups/'.$group->name.'/'.$image->image);
        if (is_file($legacy)) {
            return response()->file($legacy);
        }

        abort(404);
    }

    public function files()
    {
        $groupsBase = rtrim((string) config('filesystems.groups_path'), '/');
        $directories = Storage::directories($groupsBase);

        foreach ($directories as $archivo) {
            $directoryArr = explode('/', $archivo);
            $directory = end($directoryArr);
                /* echo  end($directory) . "<br>"*/;
            if ($this->consultGroups($directory) == 0) {

                $group = Group::create([
                    'name' => $directory,
                ]);

                $files = Storage::files($groupsBase.'/'.$directory);

                foreach ($files as $filePath) {
                    $filename = basename($filePath);
                    if (str_starts_with($filename, '.')) {
                        continue;
                    }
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
                $files = Storage::files($groupsBase.'/'.$directory);

                foreach ($files as $filePath) {
                    $filename = basename($filePath);
                    if (str_starts_with($filename, '.')) {
                        continue;
                    }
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

        GroupContentCache::bump();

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
