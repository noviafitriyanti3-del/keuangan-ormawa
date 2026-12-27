<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Transaksi;
use App\Models\Laporan;
use App\Models\Kegiatan;
use App\Services\NotifikasiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'kas_id' => 'nullable|exists:kas,id',
            'jenis_periode' => 'nullable|in:mingguan,bulanan,semester,kegiatan',
            'kegiatan_id' => 'required_if:jenis_periode,kegiatan|nullable|exists:kegiatan,id',
        ], [
            'kegiatan_id.required_if' => 'Pilih kegiatan untuk laporan per kegiatan.',
        ]);

        $jenisPeriode = $request->jenis_periode ?? 'bulanan';

        $kegiatanTerpilih = $jenisPeriode === 'kegiatan'
            ? $request->kegiatan_id
            : null;

        $daftarKegiatan = Kegiatan::orderBy('nama_kegiatan')->get();

        $tanggalMulai = $request->tanggal_mulai
            ?? now()->startOfMonth()->toDateString();

        $tanggalAkhir = $request->tanggal_akhir
            ?? now()->endOfMonth()->toDateString();

        $kasTerpilih = $request->kas_id;

        $daftarKas = Kas::orderBy('nama_kas')->get();

        // Menghitung saldo awal
        $querySaldoAwal = Kas::query();

        if ($kasTerpilih) {
            $querySaldoAwal->where('id', $kasTerpilih);
        }

        $saldoAwal = (float) $querySaldoAwal->sum('saldo_awal');

        // Menghitung transaksi sebelum periode laporan
        $querySebelumnya = Transaksi::query()
            ->whereDate('tanggal', '<', $tanggalMulai);

        if ($kasTerpilih) {
            $querySebelumnya->where('kas_id', $kasTerpilih);
        }

        $saldoAwal += (float) (clone $querySebelumnya)
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');

        $saldoAwal -= (float) (clone $querySebelumnya)
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');

        // Mengambil transaksi dalam periode laporan
        $queryTransaksi = Transaksi::with([
            'kas',
            'kategori',
            'user',
        ])
            ->whereDate('tanggal', '>=', $tanggalMulai)
            ->whereDate('tanggal', '<=', $tanggalAkhir);

        if ($kasTerpilih) {
            $queryTransaksi->where('kas_id', $kasTerpilih);
        }

        if ($kegiatanTerpilih) {
            $queryTransaksi->where('kegiatan_id', $kegiatanTerpilih);
        }

        $transaksi = (clone $queryTransaksi)
            ->orderBy('tanggal')
            ->get();

        // Menghitung total pemasukan
        $totalPemasukan = (float) (clone $queryTransaksi)
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');

        // Menghitung total pengeluaran
        $totalPengeluaran = (float) (clone $queryTransaksi)
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');

        // Menghitung saldo akhir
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
            'ringkasanKategori',
            'jenisPeriode',
            'kegiatanTerpilih',
            'daftarKegiatan'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
            'kas_id' => 'nullable|exists:kas,id',
            'jenis_periode' => 'required|in:mingguan,bulanan,semester,kegiatan',
            'kegiatan_id' => 'required_if:jenis_periode,kegiatan|nullable|exists:kegiatan,id',
        ], [
            'kegiatan_id.required_if' => 'Pilih kegiatan untuk laporan per kegiatan.',
        ]);

        $kegiatanTerpilih = $request->jenis_periode === 'kegiatan'
            ? $request->kegiatan_id
            : null;

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalAkhir = $request->tanggal_akhir;
        $kasTerpilih = $request->kas_id;

        // Menghitung saldo awal
        $queryKas = Kas::query();

        if ($kasTerpilih) {
            $queryKas->where('id', $kasTerpilih);
        }

        $saldoAwal = (float) $queryKas->sum('saldo_awal');

        // Menghitung transaksi sebelum periode
        $transaksiSebelumnya = Transaksi::query()
            ->whereDate('tanggal', '<', $tanggalMulai);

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
        $queryTransaksi = Transaksi::query()
            ->whereDate('tanggal', '>=', $tanggalMulai)
            ->whereDate('tanggal', '<=', $tanggalAkhir);

        if ($kasTerpilih) {
            $queryTransaksi->where('kas_id', $kasTerpilih);
        }

        if ($kegiatanTerpilih) {
            $queryTransaksi->where('kegiatan_id', $kegiatanTerpilih);
        }

        // Menghitung pemasukan
        $totalPemasukan = (float) (clone $queryTransaksi)
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');

        // Menghitung pengeluaran
        $totalPengeluaran = (float) (clone $queryTransaksi)
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');

        // Menghitung saldo akhir
        $saldoAkhir = $saldoAwal
            + $totalPemasukan
            - $totalPengeluaran;

        // Menyimpan riwayat laporan
        $laporan = Laporan::create([
            'jenis_periode' => $request->jenis_periode,
            'kegiatan_id' => $kegiatanTerpilih,
            'user_id' => auth()->id(),
            'kas_id' => $kasTerpilih,

            'judul_laporan' => 'Laporan Keuangan ' .
                Carbon::parse($tanggalMulai)->locale('id')->translatedFormat('d M Y') .
                ' s/d ' .
                Carbon::parse($tanggalAkhir)->locale('id')->translatedFormat('d M Y'),

            'periode_mulai' => $tanggalMulai,
            'periode_selesai' => $tanggalAkhir,
            'saldo_awal' => $saldoAwal,
            'total_pemasukan' => $totalPemasukan,
            'total_pengeluaran' => $totalPengeluaran,
            'saldo_akhir' => $saldoAkhir,
            'status' => 'draft',
        ]);

        // Mengirim notifikasi kepada pengguna lain
        NotifikasiService::kirimKePenggunaLain(
            'Laporan Baru Tersedia',
            $laporan->judul_laporan . ' telah dibuat.',
            'info',
            route('laporan.show', $laporan->id, false),
            auth()->id()
        );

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