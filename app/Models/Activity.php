<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'activity_type_id',
        'lesson_id',
    ];
    public function response()
    {
        return $this->hasMany(Response::class);
    }
}
