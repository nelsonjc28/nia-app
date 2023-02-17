<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamAttemptResource extends Model
{
    use HasFactory;
    protected $fillable = [
        'activity_response_resource_id',
        'quantity',
    ];
}
