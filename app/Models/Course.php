<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;


    protected $fillable = [
        'state_id',
        'category_id',
        'subcategory_id',
        'user_id',
        'language_id',
        'title',
        'short_detail',
        'requirements',
        'detail',
        'position',
        'includes_certificate'
    ];



    protected $appends = [
        'sub_short_detail',
        'total_lessons',
    ];


    public function getSubShortDetailAttribute()
    {
        return substr($this->short_detail, 0, 60);
    }

    public function getChapterIds()
    {
        return Chapter::where('course_id', $this->id)
            ->pluck('id');
    }

    public function getTotalLessonsAttribute()
    {
        return Lesson::whereIn('chapter_id', $this->getChapterIds())
            ->count();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function state()
    {
        return $this->BelongsTo(State::class);
    }

    public function chapters()
    {
        return $this->hasMany(Chapter::class);
    }
    public function enlists(): HasMany
    {
        return $this->hasMany(Enlist::class, 'course_id', 'id');
    }
    public function lessons()
    {
        return $this->hasManyThrough(Lesson::class, Chapter::class, 'course_id', 'chapter_id', 'id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function resources()
    {
        return $this->belongsToMany(Resource::class);
    }
}
