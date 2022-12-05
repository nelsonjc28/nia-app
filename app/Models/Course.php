<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Course extends Model
{
    use HasFactory;

    use HasTranslations;

    public $translatable = ['title', 'short_detail', 'detail', 'requirements'];


    protected $fillable = [
        'state_id',
        'category_id',
        'subcategory_id',
        'user_id',
        'language_id',
        'title',
        'short_detail',
        'requirements',
        'detail',
        'includes_certificate'
    ];

    protected $casts = [
        'detail' => 'array',
        'title' => 'json',
        'short_detail' => 'array',
        'requirements' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function state()
    {
        return $this->BelongsTo(State::class);
    }

    public function chapters()
    {
        return $this->hasMany(Chapter::class);
    }

    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }
}
