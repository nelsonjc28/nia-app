<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lesson extends Model
{
    use HasFactory, SoftDeletes;
   

    /* public $translatable = ['title']; */


    protected $fillable = [
        'state_id',
        'chapter_id',
        'lesson_type_id',
        'position',
        'title',
        'instructions',
    ];

    public function chapter()
    {
        return $this->BelongsTo(Chapter::class);
    }
    public function state()
    {
        return $this->BelongsTo(State::class);
    }

    public function activity()
    {
        return $this->hasOne(Activity::class);
    }

    public function video()
    {
        return $this->morphOne(Video::class,'videoable');
    }
    
    public function pdf()
    {
        return $this->morphOne(Pdf::class, 'pdfable');
    }

    public function compressed()
    {
        return $this->morphOne(Compressed::class, 'compressedable');
    }

    public function read()
    {
        return $this->morphOne(Read::class, 'readable');
    }

    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

}
