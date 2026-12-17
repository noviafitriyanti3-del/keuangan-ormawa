<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Riwayat perubahan transaksi (OI-01, NFR-10). */
class TransaksiLog extends Model
{
    protected $table = 'transaksi_log';

    protected $fillable = ['transaksi_id', 'user_id', 'aksi', 'data_lama', 'data_baru'];

    protected $casts = [
        'data_lama' => 'array',
        'data_baru' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
