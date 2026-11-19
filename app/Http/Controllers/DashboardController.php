<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung total saldo awal seluruh kas
        $totalSaldoAwal = Kas::sum('saldo_awal');

        // Menghitung seluruh pemasukan
        $totalPemasukan = Transaksi::where('jenis', 'pemasukan')
            ->sum('jumlah');

        // Menghitung seluruh pengeluaran
        $totalPengeluaran = Transaksi::where('jenis', 'pengeluaran')
            ->sum('jumlah');

        // Menghitung saldo akhir seluruh kas
        $totalSaldoKas = $totalSaldoAwal
            + $totalPemasukan
            - $totalPengeluaran;

        // Mengambil lima transaksi terbaru
        $transaksiTerbaru = Transaksi::with([
            'kas',
            'kategori',
            'user'
        ])
            ->latest('tanggal')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalSaldoKas',
            'totalPemasukan',
            'totalPengeluaran',
            'transaksiTerbaru'
        ));
    }
}