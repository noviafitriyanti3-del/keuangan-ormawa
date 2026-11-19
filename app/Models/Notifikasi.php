<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasFactory;

    // Nama tabel database
    protected $table = 'notifikasi';

    // Kolom yang dapat diisi
    protected $fillable = [
        'user_id',
        'judul',
        'pesan',
        'tipe',
        'link',
        'dibaca_at',
    ];

    // Konversi tipe data
    protected $casts = [
        'dibaca_at' => 'datetime',
    ];

    // =========================================
    // RELASI KE PENGGUNA
    // =========================================

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // =========================================
    // MEMERIKSA STATUS NOTIFIKASI
    // =========================================

    public function sudahDibaca(): bool
    {
        return $this->dibaca_at !== null;
    }
}
