<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;


class Chapter extends Model
{
    use HasFactory;
    use HasTranslations;

    public $translatable = ['name'];


    protected $fillable = [
        'state_id',
        'course_id',
        'name',
        'position'
    ];

    protected $appends = [
        'first_lesson',
        'last_lesson',
    ];

    public function getFirstLessonAttribute()
    {
        $lesson = Lesson::where('chapter_id', $this->id)->orderBy('position', 'ASC')
            ->first();
        return $lesson != null ? $lesson->position : '';
    }

    public function getLastLessonAttribute()
    {
        $lesson =  Lesson::where('chapter_id', $this->id)
            ->orderBy('position', 'DESC')
            ->first();
            
        return $lesson != null ? $lesson->position : '';
    }
    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson()
    {
        return $this->hasMany(Lesson::class);
    }
}
