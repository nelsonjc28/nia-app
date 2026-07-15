<?php

namespace App\Models;

use App\Support\BackblazeLessonMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Compressed extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type',
        'url',
        'compressedable_id',
        'compressedable_type',
    ];

    protected $appends = [
        'url_full',
    ];

    public function getUrlFullAttribute()
    {
        return BackblazeLessonMediaUrl::forLessonFile('compressed', $this->url);
    }

    public function compressedable()
    {
        return $this->morphTo();
    }
}
