<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceFinalSurvey extends Model
{
    use HasFactory;

    protected $fillable = [
        'enlist_resource_id',
        'q1',
        'q2',
        'q3',
        'q3_explanation',
        'q4',
        'q4_explanation',
        'q5',
        'q5_explanation',
        'q6',
        'q6_explanation',
        'q7',
        'q7_explanation',
        'q8',
        'q8_explanation',
        'q9',
        'q9_explanation',
        'q10'
    ];
}
