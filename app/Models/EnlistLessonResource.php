<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnlistLessonResource extends Model
{
    use HasFactory;

    protected $fillable = [
        'status_lesson_id',
        'enlist_resource_id',
        'lesson_id',
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function enlistResource()
    {
        return $this->belongsTo(EnlistResource::class);
    }
    public function statusLesson()
    {
        return $this->belongsTo(StatusLesson::class);
    }

    public function activityAnswer()
    {
        return $this->hasMany(ActivityAnswer::class);
    }

    public function activityImage()
    {
        return $this->hasMany(Image::class);
    }
}
