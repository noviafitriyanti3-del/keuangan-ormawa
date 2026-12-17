<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Kolom yang dapat diisi
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status_aktif',
    ];

    // Kolom yang disembunyikan
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Konversi tipe data
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'status_aktif' => 'boolean',
    ];

    // =========================================
    // RELASI SEMUA NOTIFIKASI
    // =========================================

    public function notifikasis()
    {
        return $this->hasMany(Notifikasi::class, 'user_id');
    }

    // =========================================
    // RELASI NOTIFIKASI BELUM DIBACA
    // =========================================

    public function notifikasiBelumDibaca()
    {
        return $this->hasMany(Notifikasi::class, 'user_id')
            ->whereNull('dibaca_at');
    }

    // =========================================
    // PERAN PENGGUNA (dipakai di view untuk menampilkan fitur sesuai hak akses)
    // =========================================

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isBendahara(): bool
    {
        return $this->role === 'bendahara';
    }

    public function isAnggota(): bool
    {
        return $this->role === 'anggota';
    }
}
