<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_id',
        'group_image_id',
    ];

    public function groupImage()
    {
        return $this->belongsTo(GroupImage::class);
    }
}
