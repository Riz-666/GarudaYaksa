<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail; // Jika Anda menggunakan email verification
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    public function receivesBroadcastNotificationsOn()
{
    return 'user.' . $this->id;
}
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
    'notification_enabled', // tambahkan ini
    'notification_preferences', // tambahkan ini
];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = ['password', 'remember_token'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
    'email_verified_at' => 'datetime',
    'password' => 'hashed',
    'notification_preferences' => 'array', // tambahkan ini
];



    // Di Model User, tambahkan method ini:

    public function isProfileComplete(): bool
    {
        if ($this->role === 'ortu') {
            return !empty($this->nik)
                && !empty($this->alamat)
                && !empty($this->no_hp);
        }

        // Role lain otomatis dianggap complete
        return true;
    }

    public function hasDefaultPassword(): bool
    {
        return !$this->has_set_local_password;
    }
}
