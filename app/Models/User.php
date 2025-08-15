<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // <-- Agrega esta línea
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable; // <-- Y aquí agrega HasApiTokens

    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'url',
        'imageable_id',
        'imageable_type',
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $casts = [
        'id' => "integer",
    ];

    public function imageable(): MorphTo
    {
        return $this->morphTo();
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
