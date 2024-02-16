<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'amount',
        'stripe_id',
        'date',
        'user_id',
    ];

    protected $appends = [
        'total_images',
    ];

    public function getTotalImagesAttribute()
    {
        return PurchaseImage::where('payment_id', $this->id)->count();
    }

    public function purchaseImages()
    {
        return $this->hasMany(PurchaseImage::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
