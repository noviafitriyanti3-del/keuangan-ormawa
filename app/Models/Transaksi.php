<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'kas_id',
        'kategori_id',
        'kegiatan_id',
        'user_id',
        'jenis',
        'tanggal',
        'jumlah',
        'sumber_atau_tujuan',
        'keterangan',
        'bukti_transaksi',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'decimal:2',
    ];

    /** Ekspresi tahun-bulan yang portabel untuk MySQL (produksi) dan SQLite (pengujian). */
    public static function ekspresiBulan(): string
    {
        return DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', tanggal)"
            : "DATE_FORMAT(tanggal, '%Y-%m')";
    }

    public function log()
    {
        return $this->hasMany(TransaksiLog::class, 'transaksi_id')->latest();
    }

    public function kas()
    {
        return $this->belongsTo(Kas::class, 'kas_id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}