<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

    protected $fillable = [
        'nama_kegiatan',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'anggaran',
        'status',
        'deskripsi',
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'kegiatan_id');
    }
}