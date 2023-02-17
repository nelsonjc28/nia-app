<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceActivityAnswer extends Model
{
    use HasFactory;

     protected $fillable = [
        'enlist_lesson_resource_id',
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
