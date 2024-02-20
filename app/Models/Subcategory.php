<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    use HasFactory;


    protected $fillable = [
        'name',
        'icon',
        'state_id',
        'category_id',
        'password',
    ];

    public function state()
    {
        return $this->BelongsTo(State::class);
    }

    public function category()
    {
        return $this->BelongsTo(Category::class);
    }
}
