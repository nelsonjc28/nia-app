<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'enlist_lesson_id',
        'response',
    ];

    protected $appends = [
        'response_decode',
    ];

    public function getResponseDecodeAttribute()
    {
        return json_decode($this->response);
    }
}
