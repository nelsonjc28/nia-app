<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\BelongsToRelationship;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'state_id',
        'course_id',
        'user_id',
    ];

    public function course(){
        return $this->BelongsTo(course::class);
    }

    public function enlistLessons(){
        return $this->hasMany(EnlistLesson::class);
    }
}
