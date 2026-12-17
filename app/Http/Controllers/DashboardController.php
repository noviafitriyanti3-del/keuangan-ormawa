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

        // Ringkasan bulan berjalan (UI/UX bagian 6.3)
        $bulanIndonesia = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $namaBulan = $bulanIndonesia[now()->month - 1] . ' ' . now()->year;
        $periodeBulan = [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()];
        $pemasukanBulanIni = Transaksi::where('jenis', 'pemasukan')->whereBetween('tanggal', $periodeBulan)->sum('jumlah');
        $pengeluaranBulanIni = Transaksi::where('jenis', 'pengeluaran')->whereBetween('tanggal', $periodeBulan)->sum('jumlah');

        // Data grafik per bulan (FR-29), sumber sama dengan API /api/statistik/bulanan
        $grafik = Transaksi::selectRaw(Transaksi::ekspresiBulan() . " AS bulan,
                SUM(CASE WHEN jenis = 'pemasukan' THEN jumlah ELSE 0 END) AS pemasukan,
                SUM(CASE WHEN jenis = 'pengeluaran' THEN jumlah ELSE 0 END) AS pengeluaran")
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return view('dashboard', compact(
            'grafik',
            'namaBulan',
            'pemasukanBulanIni',
            'pengeluaranBulanIni',
            'totalSaldoKas',
            'totalPemasukan',
            'totalPengeluaran',
            'transaksiTerbaru'
        ));
    }
}