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
        if (empty($this->url)) {
            return '';
        }
        $baseUrl = config('filesystems.disks.backblaze.url');
        return rtrim($baseUrl, '/') . '/public/courses/lessons/pdf/' . $this->url;
    }

    public function pdfable()
    {
        return $this->morphTo();
    }
}
