<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\BelongsToRelationship;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enlist extends Model
{
    use HasFactory, SoftDeletes;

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

    public function enlistLessons(){
        return $this->hasMany(EnlistLesson::class);
    }

}
