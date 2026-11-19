<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Laporan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'kas_id' => 'nullable|exists:kas,id',
        ]);

        // Periode default: bulan berjalan
        $tanggalMulai = $request->tanggal_mulai
            ?? now()->startOfMonth()->toDateString();

        $tanggalAkhir = $request->tanggal_akhir
            ?? now()->endOfMonth()->toDateString();

        $kasTerpilih = $request->kas_id;

        // Mengambil daftar kas
        $daftarKas = Kas::orderBy('nama_kas')->get();

        // Menghitung saldo awal pada awal periode laporan
        $querySaldoAwal = Kas::query();

        if ($kasTerpilih) {
            $querySaldoAwal->where('id', $kasTerpilih);
        }

        $saldoAwal = (float) $querySaldoAwal->sum('saldo_awal');

        $querySebelumnya = Transaksi::where('tanggal', '<', $tanggalMulai);

        if ($kasTerpilih) {
            $querySebelumnya->where('kas_id', $kasTerpilih);
        }

        $saldoAwal += (float) (clone $querySebelumnya)
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');

        $saldoAwal -= (float) (clone $querySebelumnya)
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');

        // Mengambil transaksi pada periode yang dipilih
        $queryTransaksi = Transaksi::with([
            'kas',
            'kategori',
            'user',
        ])
            ->whereBetween('tanggal', [
                $tanggalMulai,
                $tanggalAkhir
            ]);

        if ($kasTerpilih) {
            $queryTransaksi->where('kas_id', $kasTerpilih);
        }

        $transaksi = (clone $queryTransaksi)
            ->orderBy('tanggal')
            ->get();

        // Menghitung pemasukan dan pengeluaran
        $totalPemasukan = (float) (clone $queryTransaksi)
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');

        $totalPengeluaran = (float) (clone $queryTransaksi)
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');

        $saldoAkhir = $saldoAwal
            + $totalPemasukan
            - $totalPengeluaran;

        // Ringkasan transaksi berdasarkan kategori
        $ringkasanKategori = $transaksi
            ->groupBy('kategori_id')
            ->map(function ($items) {
                $pertama = $items->first();

                return [
                    'nama_kategori' => $pertama->kategori->nama_kategori
                        ?? 'Tanpa Kategori',

                    'jenis' => $pertama->jenis,

                    'total' => (float) $items->sum('jumlah'),
                ];
            })
            ->values();

        return view('laporan.index', compact(
            'daftarKas',
            'kasTerpilih',
            'tanggalMulai',
            'tanggalAkhir',
            'saldoAwal',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir',
            'transaksi',
            'ringkasanKategori'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
            'kas_id' => 'nullable|exists:kas,id',
        ]);

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalAkhir = $request->tanggal_akhir;
        $kasTerpilih = $request->kas_id;

        // Menghitung saldo awal
        $queryKas = Kas::query();

        if ($kasTerpilih) {
            $queryKas->where('id', $kasTerpilih);
        }

        $saldoAwal = (float) $queryKas->sum('saldo_awal');

        // Menghitung transaksi sebelum periode laporan
        $transaksiSebelumnya = Transaksi::where(
            'tanggal',
            '<',
            $tanggalMulai
        );

        if ($kasTerpilih) {
            $transaksiSebelumnya->where('kas_id', $kasTerpilih);
        }

        $saldoAwal += (float) (clone $transaksiSebelumnya)
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');

        $saldoAwal -= (float) (clone $transaksiSebelumnya)
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');

        // Mengambil transaksi sesuai periode
        $queryTransaksi = Transaksi::whereBetween('tanggal', [
            $tanggalMulai,
            $tanggalAkhir
        ]);

        if ($kasTerpilih) {
            $queryTransaksi->where('kas_id', $kasTerpilih);
        }

        $totalPemasukan = (float) (clone $queryTransaksi)
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');

        $totalPengeluaran = (float) (clone $queryTransaksi)
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');

        $saldoAkhir = $saldoAwal
            + $totalPemasukan
            - $totalPengeluaran;

        // Menyimpan riwayat laporan
        Laporan::create([
            'user_id' => auth()->id(),
            'kas_id' => $kasTerpilih,
            'judul_laporan' => 'Laporan Keuangan ' .
                date('d-m-Y', strtotime($tanggalMulai)) .
                ' s/d ' .
                date('d-m-Y', strtotime($tanggalAkhir)),
            'periode_mulai' => $tanggalMulai,
            'periode_selesai' => $tanggalAkhir,
            'saldo_awal' => $saldoAwal,
            'total_pemasukan' => $totalPemasukan,
            'total_pengeluaran' => $totalPengeluaran,
            'saldo_akhir' => $saldoAkhir,
            'status' => 'draft',
        ]);

        return redirect()
            ->route('laporan.riwayat')
            ->with('success', 'Riwayat laporan berhasil disimpan.');
    }

    public function riwayat()
    {
        $laporan = Laporan::with(['user', 'kas'])
            ->latest()
            ->get();

        return view('laporan.riwayat', compact('laporan'));
    }

    public function show($id)
    {
        $laporan = Laporan::with(['user', 'kas'])
            ->findOrFail($id);

        return view('laporan.detail', compact('laporan'));
    }

    public function downloadPdf($id)
    {
        $laporan = Laporan::with(['user', 'kas'])
            ->findOrFail($id);

        $pdf = Pdf::loadView('laporan.pdf', compact('laporan'))
            ->setPaper('a4', 'portrait');

        return $pdf->download(
            'Laporan-Keuangan-Ormawa-' . $laporan->id . '.pdf'
        );
    }
}