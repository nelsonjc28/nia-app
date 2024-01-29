<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_id',
        'group_image_id',
    ];

    public function groupImage()
    {
        return $this->belongsTo(GroupImage::class);
    }
}
