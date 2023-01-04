<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnlistLesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'status_lesson_id',
        'enlist_id',
        'lesson_id',
    ];
}
