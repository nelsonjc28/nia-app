<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityResponseResource extends Model
{
    use HasFactory;

    protected $fillable = [
        'response_id',
        'enlist_lesson_resource_id',
        'selected_option',
    ];

    public function attempt()
    {
        return $this->hasOne(ExamAttemptResource::class);
    }

    public function examHit()
    {
        return $this->hasOne(ExamHitResource::class);
    }
}
