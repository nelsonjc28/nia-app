<?php

namespace App\Models;

use App\Support\BackblazeLessonMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnotherFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'url',
        'another_fileable_id',
        'another_fileable_type',
    ];

    protected $appends = [
        'Full_url',
    ];

    public function getFullUrlAttribute()
    {
        return BackblazeLessonMediaUrl::forLessonFile('pdf', $this->url);
    }

    public function anotherFileable()
    {
        return $this->morphTo();
    }
}
