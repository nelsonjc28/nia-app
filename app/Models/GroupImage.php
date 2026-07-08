<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'price',
    ];

    public function image()
    {
        return $this->morphOne(Image::class, 'imageable')->where('type', 'original');
    }
    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
