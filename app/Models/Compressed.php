<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compressed extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'url',
        'compressedable_id',
        'compressedable_type',
    ];

    public function compressedable()
    {
        return $this->morphTo();
    }
}
