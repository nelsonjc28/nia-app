<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'url',
        'videoable_id',
        'videoable_type',
    ];

    protected $appends = [
        'url_full',
    ];

    public function getUrlFullAttribute()
    {
        if (empty($this->url)) {
            return '';
        }
        $baseUrl = config('filesystems.disks.backblaze.url');
        return rtrim($baseUrl, '/') . '/public/courses/lessons/video/' . $this->url;
    }

    public function videoable()
    {
        return $this->morphTo();
    }
}
