<?php

namespace App\Models;

use App\Support\BackblazeLessonMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Video extends Model
{
    use HasFactory, SoftDeletes;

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
        return BackblazeLessonMediaUrl::forLessonFile('video', $this->url);
    }

    public function videoable()
    {
        return $this->morphTo();
    }
}
