<?php

namespace App\Console\Commands;

use App\Models\GroupImage;
use App\Models\Image;
use App\Support\GroupContentCache;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Img;

class GenerateGroupImageThumbnails extends Command
{
    protected $signature = 'groups:generate-thumbnails {--limit=100 : Máximo de imágenes a procesar}';

    protected $description = 'Genera thumbnails para fotos de grupo que aún no los tienen';

    public function handle(): int
    {
        $limit = max(1, (int) $this->option('limit'));

        $images = Image::query()
            ->where('imageable_type', GroupImage::class)
            ->where(function ($query) {
                $query->whereNull('thumbnail')->orWhere('thumbnail', '');
            })
            ->limit($limit)
            ->get();

        if ($images->isEmpty()) {
            $this->info('No hay imágenes pendientes de thumbnail.');

            return self::SUCCESS;
        }

        $processed = 0;

        foreach ($images as $image) {
            $image->loadMissing('imageable.group');
            $group = $image->imageable?->group;
            if ($group === null || $image->image === '') {
                continue;
            }

            $storagePath = rtrim((string) config('filesystems.groups_path'), '/').'/'.$group->name;
            $legacyPath = public_path('groups/'.$group->name.'/'.$image->image);
            $storageKey = $this->resolveStorageKey($image, $storagePath, $group->name);

            if ($storageKey === null && ! is_file($legacyPath)) {
                $this->warn("No se encontró original para imagen #{$image->id}");
                continue;
            }

            $thumbFileName = 'thumb_'.$image->image;
            $tempDir = storage_path('app/temp');
            if (! File::isDirectory($tempDir)) {
                File::makeDirectory($tempDir, 0755, true);
            }

            $tempThumb = $tempDir.'/'.$thumbFileName;

            try {
                if ($storageKey !== null) {
                    $tempOriginal = $tempDir.'/thumb-src-'.$image->id.'-'.$image->image;
                    file_put_contents($tempOriginal, Storage::get($storageKey));
                    $source = $tempOriginal;
                } else {
                    $tempOriginal = null;
                    $source = $legacyPath;
                }

                $thumb = Img::make($source);
                $thumb->resize(400, 400, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
                $thumb->save($tempThumb, 80);

                Storage::putFileAs($storagePath, new \Illuminate\Http\File($tempThumb), $thumbFileName);

                $image->thumbnail = $thumbFileName;
                $image->thumbnail_object_key = $storagePath.'/'.$thumbFileName;
                if ($image->object_key === null || $image->object_key === '') {
                    $image->object_key = $storageKey ?? ($storagePath.'/'.$image->image);
                }
                $image->save();

                $processed++;
                $this->line("Thumbnail generado: #{$image->id}");
            } catch (\Throwable $e) {
                $this->error("Error imagen #{$image->id}: {$e->getMessage()}");
            } finally {
                if (! empty($tempOriginal) && is_file($tempOriginal)) {
                    @unlink($tempOriginal);
                }
                @unlink($tempThumb);
            }
        }

        if ($processed > 0) {
            GroupContentCache::bump();
        }

        $this->info("Procesadas {$processed} imágenes.");

        return self::SUCCESS;
    }

    private function resolveStorageKey(Image $image, string $storagePath, string $groupName): ?string
    {
        $candidates = array_unique(array_filter([
            $image->object_key,
            $storagePath.'/'.$image->image,
            'groups/'.$groupName.'/'.$image->image,
        ]));

        foreach ($candidates as $candidate) {
            if (Storage::exists($candidate)) {
                return $candidate;
            }
        }

        return null;
    }
}
