<?php

namespace App\Models;

use App\Support\BackblazeLessonMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pdf extends Model
{
    use HasFactory, SoftDeletes;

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
        return BackblazeLessonMediaUrl::forLessonFile('pdf', $this->url);
    }

    public function pdfable()
    {
        return $this->morphTo();
    }
}
