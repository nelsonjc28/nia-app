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

    protected $appends = [
        'url_full',
    ];

    public function getUrlFullAttribute()
    {
        if (empty($this->url)) {
            return '';
        }
        $baseUrl = config('filesystems.disks.backblaze.url');
        return rtrim($baseUrl, '/') . '/public/courses/lessons/compressed/' . $this->url;
    }

    public function compressedable()
    {
        return $this->morphTo();
    }
}
