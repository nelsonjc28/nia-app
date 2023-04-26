<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\BelongsToRelationship;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EnlistLesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'status_lesson_id',
        'enlist_id',
        'lesson_id',
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function enlist()
    {
        return $this->belongsTo(Enlist::class);
    }
    public function statusLesson()
    {
        return $this->belongsTo(StatusLesson::class);
    }

    public function activityAnswer()
    {
        return $this->hasMany(ActivityAnswer::class);
    }
    public function activityNotification()
    {
        return $this->hasMany(ActivityNotification::class);
    }

    public function activityImage()
    {
        return $this->hasMany(Image::class);
    }

    public function anotherFile()
    {
        return $this->morphOne(AnotherFile::class, 'anotherFileable');
    }
    public function pdf()
    {
        return $this->hasOne(Pdf::class, 'pdfable_id', 'id');
    }
}
