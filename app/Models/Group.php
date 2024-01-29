<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'parent_group_id',
        'password',
    ];

    protected $appends = [
        'parent',
    ];

    public function getParentAttribute()
    {
        return Group::where('id', $this->parent_group_id)->first();
    }

    public function groupImages(){
        return $this->hasMany(GroupImage::class);
        
    }

    
}
