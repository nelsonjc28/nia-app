<?php

namespace App\Models;

use App\Support\BackblazeLessonMediaUrl;
use App\Support\BucketFileResponse;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'type',
        'imageable_id',
        'imageable_type',
    ];

    protected $appends = [
        'url',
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
            return $this->groupImagePublicUrl();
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

    /**
     * URL para miniaturas de fotos de grupo: legacy en public/groups, URL pública S3/B2, o proxy autenticado.
     */
    protected function groupImagePublicUrl(): string
    {
        $this->loadMissing('imageable.group');
        $group = $this->imageable?->group;
        if ($group === null) {
            return '';
        }

        $storagePath = rtrim((string) config('filesystems.groups_path'), '/').'/'.$group->name.'/'.$this->image;

        if (is_file(public_path('groups/'.$group->name.'/'.$this->image))) {
            return asset('groups/'.$group->name.'/'.$this->image);
        }

        $resolved = BucketFileResponse::resolvePath($storagePath);
        $diskName = config('filesystems.default');
        $isS3 = (config("filesystems.disks.{$diskName}.driver") ?? '') === 's3';

        if ($resolved !== null && $this->id !== null) {
            return route('img_group.serve', ['image' => $this->id], true);
        }

        if ($resolved !== null && $isS3) {
            return Storage::disk($diskName)->url($resolved);
        }

        $baseUrl = rtrim((string) config('filesystems.disks.backblaze.url'), '/');
        if ($baseUrl !== '') {
            return $baseUrl.'/'.ltrim($storagePath, '/');
        }

        return $this->id !== null ? route('img_group.serve', ['image' => $this->id], true) : '';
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
