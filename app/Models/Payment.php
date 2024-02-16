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

    public function purchaseImages()
    {
        return $this->hasMany(PurchaseImage::class);
    }

    public function purchasePackages()
    {
        return $this->hasMany(PurchasePackage::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
