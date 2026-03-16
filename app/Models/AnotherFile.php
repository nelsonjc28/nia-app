<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnotherFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'url',
        'another_fileable_id',
        'another_fileable_type',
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

    public function anotherFileable()
    {
        return $this->morphTo();
    }
}
