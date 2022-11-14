<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Read extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
        'readable_id',
        'readable_type',
    ];
    public function readable()
    {
        return $this->morphTo();
    }
}
