<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang bisa diisi (mass assignable).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // tambahkan role
    ];

    /**
     * Kolom yang harus disembunyikan (hidden).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Konversi tipe data otomatis.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Helper untuk cek role user.
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isManajer()
    {
        return $this->role === 'manajer';
    }

    public function isKaryawan()
    {
        return $this->role === 'karyawan';
    }
}
