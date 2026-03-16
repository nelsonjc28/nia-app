<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'type',
        'imageable_id',
        'imageable_type',
    ];

    public function imageable()
    {
        return $this->morphTo();
    }

    public function getUrlAttribute()
    {
        // Obtenemos la URL base del config: https://f005.backblazeb2.com/file/Niacursos
        $baseUrl = config('filesystems.disks.backblaze.url');

        // Retornamos la ruta completa al archivo
        return config('filesystems.disks.backblaze.url') . "/public/courses/coverImg/" . $this->image;
    }
   
}
