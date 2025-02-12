<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AvailablePhotoCounter extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'package_id',
        'numb_img',
        'date_from',
        'date_to',
        'is_active',
    ];

    public function groupImage()
    {
        return $this->belongsTo(GroupImage::class);
    }
}
