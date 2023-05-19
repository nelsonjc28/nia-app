<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'state_id',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'resource_user', 'resource_id', 'user_id');
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_resource', 'resource_id', 'course_id');
    }
    
    public function state()
    {
        return $this->BelongsTo(State::class);
    }

    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }
}
