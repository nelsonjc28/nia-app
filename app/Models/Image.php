<?php

namespace App\Models;

use App\Support\BackblazeLessonMediaUrl;
use App\Support\GroupImageUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'type',
        'object_key',
        'thumbnail',
        'thumbnail_object_key',
        'upload_batch_uuid',
        'imageable_id',
        'imageable_type',
    ];

    protected $appends = [
        'url',
        'thumbnail_url',
    ];

    public function imageable()
    {
        return $this->morphTo();
    }

    public function getUrlAttribute(): string
    {
        if (empty($this->image)) {
            return '';
        }
        if (preg_match('#^https?://#i', $this->image)) {
            return $this->image;
        }
        if (($this->imageable_type ?? '') === \App\Models\Lesson::class) {
            return BackblazeLessonMediaUrl::forLessonFile('image', $this->image);
        }
        if (($this->imageable_type ?? '') === \App\Models\GroupImage::class) {
            return GroupImageUrl::forImage($this, null, false);
        }

        $baseUrl = rtrim((string) config('filesystems.disks.backblaze.url'), '/');
        $path = $this->getStoragePathPrefix();
        if ($baseUrl !== '') {
            return $baseUrl . '/public/' . $path . $this->image;
        }

        $disk = config('filesystems.default');
        $relative = $path . $this->image;
        if (($config = config("filesystems.disks.{$disk}")) && ($config['driver'] ?? '') === 's3') {
            return Storage::disk($disk)->url($relative);
        }

        return '';
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (($this->imageable_type ?? '') !== \App\Models\GroupImage::class) {
            return $this->url;
        }

        return GroupImageUrl::thumbnailUrl($this);
    }

    /**
     * Prefijo de ruta en Storage según el tipo de modelo relacionado (imageable).
     */
    protected function getStoragePathPrefix(): string
    {
        $type = $this->imageable_type ?? '';

        if ($type === \App\Models\Course::class) {
            return 'courses/coverImg/';
        }
        if ($type === \App\Models\User::class) {
            return 'profile/';
        }
        if ($type === \App\Models\Lesson::class) {
            return 'courses/lessons/image/';
        }
        $groupsBase = rtrim((string) config('filesystems.groups_path'), '/').'/';
        if ($type === \App\Models\GroupImage::class && $this->relationLoaded('imageable')) {
            $group = $this->imageable->group ?? null;
            return $group ? $groupsBase.$group->name.'/' : $groupsBase.'image/';
        }
        if ($type === \App\Models\GroupImage::class) {
            $this->loadMissing('imageable.group');

            return $groupsBase.$this->imageable->group->name.'/';
        }

        return 'courses/coverImg/';
    }
}
