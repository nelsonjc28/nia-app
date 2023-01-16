<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pdf extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'url',
        'pdfable_id',
        'pdfable_type',
    ];

    protected $appends = [
        'Full_url',
    ];
    public function getFullUrlAttribute()
    {
        return public_path('courses/lessons/pdf/') . $this->url;
    }

    public function pdfable()
    {
        return $this->morphTo();
    }
}
