<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Activity extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'activity_type_id',
        'lesson_id',
    ];

    protected $appends = [
        'full_description',
    ];
    
    public function getFullDescriptionAttribute()
    {
        return str_replace(array("\r\n", "\n\r", "\r", "\n"), "<br/>", $this->description);
    }

    public function response()
    {
        return $this->hasMany(Response::class);
    }
}
