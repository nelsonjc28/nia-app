<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'enlist_lesson_id',
        'user_id',
        'read',
        'enlist_id',
    ];

    public function enlistLesson()
    {
        return $this->belongsTo(EnlistLesson::class);
    }
}
