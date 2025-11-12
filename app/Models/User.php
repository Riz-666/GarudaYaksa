<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'nik',
        'alamat',
        'no_hp',
        'google_id',
        'has_set_local_password',
        'notification_enabled',
        'notification_preferences',
        'fcm_token',
        'device_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'notification_preferences' => 'array',
    ];

    // JANGAN ADA METHOD LAIN SELAIN INI
    public function isProfileComplete(): bool
    {
        if ($this->role === 'ortu') {
            return !empty($this->nik)
                && !empty($this->alamat)
                && !empty($this->no_hp);
        }
        return true;
    }

    public function hasDefaultPassword(): bool
    {
        return !$this->has_set_local_password;
    }
}
