<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnlistResource extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'state_id',
        'course_id',
        'user_id',
    ];

    public function state()
    {
        return $this->BelongsTo(State::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function courses()
    {
        return $this->belongsTo(Course::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function enlistLessonResource(){
        return $this->hasMany(EnlistLessonResource::class);
    }
}
