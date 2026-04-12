<?php

namespace App\Models;

use App\Support\BackblazeLessonMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'type',
        'imageable_id',
        'imageable_type',
    ];

    public function imageable()
    {
        return $this->morphTo();
    }

    public function getUrlAttribute()
    {
        if (empty($this->image)) {
            return '';
        }
        if (($this->imageable_type ?? '') === \App\Models\Lesson::class) {
            return BackblazeLessonMediaUrl::forLessonFile('image', $this->image);
        }
        $baseUrl = rtrim(config('filesystems.disks.backblaze.url'), '/');
        $path = $this->getStoragePathPrefix();
        return $baseUrl . '/public/' . $path . $this->image;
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
        if ($type === \App\Models\GroupImage::class && $this->relationLoaded('imageable')) {
            $group = $this->imageable->group ?? null;
            return $group ? 'groups/' . $group->name . '/' : 'groups/image/';
        }
        if ($type === \App\Models\GroupImage::class) {
            $this->loadMissing('imageable.group');
            return 'groups/' . $this->imageable->group->name . '/';
        }

        return 'courses/coverImg/';
    }
   
}
