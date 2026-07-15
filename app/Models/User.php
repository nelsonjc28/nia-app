<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'last_name',
        'role_id',
        'state_id',
        'img_profile',
        'gender_id',
        'cell_phone',
        'email',
        'password',
        'category_id',
        'subcategory_id',
        'stripe_client_id',
        'can_download',
        'nia_external_id'
    ];

    protected $appends = [
        'full_name',
    ];
    public function getFullNameAttribute()
    {
        return $this->name . ' ' . $this->last_name;
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function role()
    {
        return $this->BelongsTo(Role::class);
    }

    public function state()
    {
        return $this->BelongsTo(State::class);
    }

    public function gender()
    {
        return $this->BelongsTo(Gender::class);
    }
    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    /** URL para img_profile (columna directa) usando la misma lógica Backblaze. */
    public function getImgProfileUrlAttribute(): string
    {
        if (empty($this->img_profile)) {
            return '';
        }
        $baseUrl = rtrim(config('filesystems.disks.backblaze.url'), '/');
        return $baseUrl . '/public/profile/' . $this->img_profile;
    }

    public function resources()
    {
        return $this->belongsToMany(Resource::class, 'resource_user', 'user_id', 'resource_id');
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    public function enlists()
    {
        return $this->hasMany(Enlist::class, 'user_id');
    }

    public function notifications()
    {
        return $this->hasMany(ActivityNotification::class);
    }
    
}
