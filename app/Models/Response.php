<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Response extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'question',
        'activity_id',
        'response_type_id',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
    ];

    public function activityResponse()
    {
        return $this->hasOne(ActivityResponse::class);
    }

    public function activityResponseResource()
    {
        return $this->hasOne(ActivityResponseResource::class);
    }
}
