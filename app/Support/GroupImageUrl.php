<?php

namespace App\Support;

use App\Models\GroupImage;
use App\Models\Image;
use Illuminate\Support\Facades\Storage;

/**
 * URLs de fotos de grupo sin comprobar existencia en el bucket (listados rápidos).
 */
final class GroupImageUrl
{
    public static function forImage(Image $image, ?string $groupName = null, bool $thumbnail = false): string
    {
        if (empty($image->image)) {
            return '';
        }

        if (preg_match('#^https?://#i', $image->image)) {
            return $image->image;
        }

        $groupName = $groupName ?? self::resolveGroupName($image);
        if ($groupName === '') {
            return self::proxyUrl($image);
        }

        $filename = $thumbnail && ! empty($image->thumbnail)
            ? $image->thumbnail
            : $image->image;

        $objectKey = $thumbnail && ! empty($image->thumbnail_object_key)
            ? $image->thumbnail_object_key
            : ($image->object_key ?? '');

        if ($objectKey !== '') {
            if ($thumbnail && ! empty($image->thumbnail_object_key)) {
                $direct = self::publicUrlForKey($objectKey);

                return $direct !== '' ? $direct : self::proxyUrl($image);
            }

            if (! $thumbnail) {
                $direct = self::publicUrlForKey($objectKey);

                return $direct !== '' ? $direct : self::proxyUrl($image);
            }

            $objectKey = self::buildObjectKey($groupName, $filename);
        } else {
            $objectKey = self::buildObjectKey($groupName, $filename);
        }

        $legacy = public_path('groups/'.$groupName.'/'.$filename);
        if (is_file($legacy)) {
            return asset('groups/'.$groupName.'/'.$filename);
        }

        $direct = self::publicUrlForKey($objectKey);
        if ($direct !== '') {
            return $direct;
        }

        return self::proxyUrl($image);
    }

    public static function thumbnailUrl(Image $image, ?string $groupName = null): string
    {
        return self::forImage($image, $groupName, true);
    }

    public static function publicUrlForKey(string $objectKey): string
    {
        $objectKey = ltrim(str_replace('\\', '/', trim($objectKey)), '/');
        if ($objectKey === '') {
            return '';
        }

        $diskName = config('filesystems.default');
        $config = config("filesystems.disks.{$diskName}", []);
        $baseUrl = rtrim((string) ($config['url'] ?? ''), '/');

        if ($baseUrl !== '') {
            return $baseUrl.'/'.$objectKey;
        }

        $backblazeUrl = rtrim((string) config('filesystems.disks.backblaze.url'), '/');
        if ($backblazeUrl !== '') {
            return $backblazeUrl.'/'.ltrim($objectKey, '/');
        }

        if (($config['driver'] ?? '') === 's3') {
            try {
                return Storage::disk($diskName)->url($objectKey);
            } catch (\Throwable) {
                return '';
            }
        }

        return '';
    }

    public static function buildObjectKey(string $groupName, string $filename): string
    {
        $groupsPath = rtrim((string) config('filesystems.groups_path'), '/');
        $folder = trim(str_replace(['..', "\0", '\\'], '', $groupName), '/');

        return $groupsPath.'/'.$folder.'/'.$filename;
    }

    private static function resolveGroupName(Image $image): string
    {
        if (($image->imageable_type ?? '') !== GroupImage::class) {
            return '';
        }

        if ($image->relationLoaded('imageable') && $image->imageable !== null) {
            if ($image->imageable->relationLoaded('group') && $image->imageable->group !== null) {
                return (string) $image->imageable->group->name;
            }

            $image->imageable->loadMissing('group');

            return (string) ($image->imageable->group->name ?? '');
        }

        $image->loadMissing('imageable.group');

        return (string) ($image->imageable?->group?->name ?? '');
    }

    private static function proxyUrl(Image $image): string
    {
        return $image->id !== null
            ? route('img_group.serve', ['image' => $image->id], true)
            : '';
    }
}
