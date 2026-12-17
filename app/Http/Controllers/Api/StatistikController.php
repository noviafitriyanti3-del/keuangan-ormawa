<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;

class StatistikController extends Controller
{
    /** GET /api/statistik/bulanan: ringkasan pemasukan dan pengeluaran per bulan (FR-29, FR-32). */
    public function bulanan()
    {
        $data = Transaksi::selectRaw(Transaksi::ekspresiBulan() . " AS bulan,
                SUM(CASE WHEN jenis = 'pemasukan' THEN jumlah ELSE 0 END) AS pemasukan,
                SUM(CASE WHEN jenis = 'pengeluaran' THEN jumlah ELSE 0 END) AS pengeluaran")
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->map(fn ($r) => [
                'bulan' => $r->bulan,
                'pemasukan' => (int) $r->pemasukan,
                'pengeluaran' => (int) $r->pengeluaran,
            ]);

        return response()->json(['data' => $data]);
    }
}
