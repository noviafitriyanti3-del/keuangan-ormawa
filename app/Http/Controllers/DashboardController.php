<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Transaksi;
use App\Models\User;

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

        // Saldo per kas (kartu di dashboard)
        $daftarKas = Kas::orderBy('nama_kas')->get()->map(function ($kas) {
            $kas->saldo = (float) $kas->saldo_awal
                + (float) $kas->transaksi()->where('jenis', 'pemasukan')->sum('jumlah')
                - (float) $kas->transaksi()->where('jenis', 'pengeluaran')->sum('jumlah');

            return $kas;
        });

        // Saldo harian selama satu tahun terakhir (grafik Total Saldo)
        $mulai = now()->subYear()->startOfDay();
        $harian = Transaksi::where('tanggal', '>=', $mulai->toDateString())->get(['tanggal', 'jenis', 'jumlah'])
            ->groupBy(fn ($t) => $t->tanggal->toDateString())
            ->map(fn ($grup) => $grup->sum(fn ($t) => ($t->jenis === 'pemasukan' ? 1 : -1) * (float) $t->jumlah));
        $berjalan = (float) $totalSaldoAwal;
        foreach (Transaksi::where('tanggal', '<', $mulai->toDateString())->get(['jenis', 'jumlah']) as $t) {
            $berjalan += ($t->jenis === 'pemasukan' ? 1 : -1) * (float) $t->jumlah;
        }
        $seriSaldo = [];
        for ($hari = $mulai->copy(); $hari->lte(now()); $hari->addDay()) {
            $berjalan += $harian[$hari->toDateString()] ?? 0;
            $seriSaldo[] = [$hari->toDateString(), $berjalan];
        }

        // Perubahan saldo dibanding akhir bulan lalu
        $saldoBulanLalu = (float) (collect($seriSaldo)->last(fn ($s) => $s[0] < now()->startOfMonth()->toDateString())[1] ?? 0);
        $perubahan = $saldoBulanLalu > 0 ? (end($seriSaldo)[1] - $saldoBulanLalu) / $saldoBulanLalu * 100 : null;

        // Enam bulan terakhir (grafik batang)
        $perBulan = collect(range(5, 0))->map(function ($mundur) use ($grafik) {
            $bulan = now()->startOfMonth()->subMonths($mundur);
            $baris = $grafik->firstWhere('bulan', $bulan->format('Y-m'));

            return [
                'label' => $bulan->locale('id')->translatedFormat('M'),
                'pemasukan' => (float) ($baris->pemasukan ?? 0),
                'pengeluaran' => (float) ($baris->pengeluaran ?? 0),
            ];
        });

        // Jumlah transaksi per bulan, enam bulan terakhir
        $jumlahPerBulan = collect(range(5, 0))->map(function ($mundur) {
            $bulan = now()->startOfMonth()->subMonths($mundur);

            return Transaksi::whereBetween('tanggal', [$bulan->toDateString(), $bulan->copy()->endOfMonth()->toDateString()])->count();
        });

        $anggotaAktif = User::where('status_aktif', true)->orderBy('name')->get(['name']);

        return view('dashboard', compact(
            'daftarKas',
            'seriSaldo',
            'perubahan',
            'perBulan',
            'anggotaAktif',
            'jumlahPerBulan',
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