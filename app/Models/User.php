<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'full_name',
        'avatar_url',
        'email_verified',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'last_login_at'    => 'datetime',
        'is_active'        => 'boolean',
        'email_verified'   => 'boolean',
        'role'             => 'integer',
    ];

    /** Is this user an administrator? */
    public function isAdmin(): bool
    {
        return $this->role === 1;
    }
}
