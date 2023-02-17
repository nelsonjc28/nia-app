<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceComment extends Model
{
    use HasFactory;

    
    protected $fillable = [
        'mensaje',
        'activity_id',
        'activity_type_id',
        'user_id'
    ];
}
