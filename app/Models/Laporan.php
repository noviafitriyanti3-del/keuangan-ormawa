<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';

    protected $fillable = [
        'user_id',
        'kas_id',
        'kegiatan_id',
        'jenis_periode',
        'judul_laporan',
        'periode_mulai',
        'periode_selesai',
        'saldo_awal',
        'total_pemasukan',
        'total_pengeluaran',
        'saldo_akhir',
        'file_laporan',
        'status',
    ];

    protected $casts = [
        'periode_mulai' => 'date',
        'periode_selesai' => 'date',
        'saldo_awal' => 'decimal:2',
        'total_pemasukan' => 'decimal:2',
        'total_pengeluaran' => 'decimal:2',
        'saldo_akhir' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    public function kas()
    {
        return $this->belongsTo(Kas::class, 'kas_id');
    }

    public function getTransaksiAttribute()
    {
        $query = Transaksi::with(['kas', 'kategori', 'user'])
            ->whereBetween('tanggal', [
                $this->periode_mulai,
                $this->periode_selesai,
            ]);

        if ($this->kas_id) {
            $query->where('kas_id', $this->kas_id);
        }

        if ($this->kegiatan_id) {
            $query->where('kegiatan_id', $this->kegiatan_id);
        }

        return $query->orderBy('tanggal')->get();
    }
}