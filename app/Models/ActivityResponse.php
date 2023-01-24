<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'response_id',
        'enlist_lesson_id',
        'selected_option',
    ];

    public function attempt()
    {
        return $this->hasOne(ExamAttempt::class);
    }

    public function examHit()
    {
        return $this->hasOne(ExamHit::class);
    }
}
