<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use PhpParser\Builder\Use_;

class Course extends Model
{
    use HasFactory;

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
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function state()
    {
        return $this->BelongsTo(State::class);
    }
}
