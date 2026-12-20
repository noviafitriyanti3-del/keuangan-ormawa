<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Kas;
use App\Models\Kategori;
use App\Models\Kegiatan;
use App\Services\NotifikasiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\TransaksiLog;

class TransaksiController extends Controller
{
    // =========================================
    // MENAMPILKAN DAFTAR TRANSAKSI
    // =========================================

    public function index(Request $request)
    {
        $query = Transaksi::with([
            'kas',
            'kategori',
            'kegiatan',
            'user',
            'log.user'
        ]);

        // Pencarian transaksi
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('keterangan', 'like', '%' . $search . '%')
                    ->orWhere('sumber_atau_tujuan', 'like', '%' . $search . '%')

                    ->orWhereHas('kategori', function ($kategori) use ($search) {
                        $kategori->where(
                            'nama_kategori',
                            'like',
                            '%' . $search . '%'
                        );
                    })

                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where(
                            'name',
                            'like',
                            '%' . $search . '%'
                        );
                    });

            });
        }

        // Filter jenis transaksi
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Filter tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal',
                '>=',
                $request->tanggal_mulai
            );
        }

        // Filter tanggal selesai
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'tanggal',
                '<=',
                $request->tanggal_selesai
            );
        }

        // Pagination transaksi
        $transaksis = $query
            ->latest('tanggal')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Data kategori untuk dropdown filter
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('transaksi.index', compact(
            'transaksis',
            'kategoris'
        ));
    }


    // =========================================
    // FORM TAMBAH TRANSAKSI
    // =========================================

    public function create()
    {
        $kas = Kas::where('status_aktif', true)->get();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        $kegiatans = Kegiatan::orderBy('nama_kegiatan')->get();

        return view('transaksi.create', compact(
            'kas',
            'kategoris',
            'kegiatans'
        ));
    }


    // =========================================
    // MENYIMPAN TRANSAKSI
    // =========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kas_id' => 'required|exists:kas,id',
            'kategori_id' => 'required|exists:kategori,id',
            'kegiatan_id' => 'nullable|exists:kegiatan,id',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric|gt:0',
            'sumber_atau_tujuan' => 'required|string|max:150',
            'keterangan' => 'nullable|string',
            'bukti_transaksi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $kategori = Kategori::findOrFail($validated['kategori_id']);

        if ($kategori->jenis !== $validated['jenis']) {
            return back()->withInput()->withErrors([
                'kategori_id' => 'Jenis kategori harus sesuai dengan jenis transaksi.'
            ]);
        }

        $kas = Kas::where('status_aktif', true)
            ->findOrFail($validated['kas_id']);

        $saldo = (float) $kas->saldo_awal
            + (float) $kas->transaksi()
                ->where('jenis', 'pemasukan')
                ->sum('jumlah')
            - (float) $kas->transaksi()
                ->where('jenis', 'pengeluaran')
                ->sum('jumlah');

        // OI-03 (DPPL): saldo tidak cukup hanya diberi peringatan, transaksi tetap disimpan.
        $peringatanSaldo = $validated['jenis'] === 'pengeluaran'
            && (float) $validated['jumlah'] > $saldo;

        // Upload bukti transaksi
        if ($request->hasFile('bukti_transaksi')) {
            $validated['bukti_transaksi'] = $request
                ->file('bukti_transaksi')
                ->store('bukti-transaksi', 'local'); // privat, diakses lewat route bukti
        }

        // Menyimpan ID pengguna yang melakukan transaksi
        $validated['user_id'] = auth()->id();

        // Simpan transaksi (NFR-07: satu transaksi basis data)
        $transaksi = DB::transaction(function () use ($validated) {
            return Transaksi::create($validated);
        });

        // =====================================
        // NOTIFIKASI OTOMATIS TRANSAKSI BARU
        // =====================================

        $jenisTransaksi = ucfirst($transaksi->jenis);

        $judul = 'Transaksi ' . $jenisTransaksi . ' Baru';

        $pesan = 'Transaksi ' . $transaksi->jenis
            . ' sebesar Rp ' . number_format(
                $transaksi->jumlah,
                0,
                ',',
                '.'
            )
            . ' berhasil ditambahkan. Keterangan: '
            . ($transaksi->keterangan ?: 'Tidak ada keterangan');

        NotifikasiService::kirimKePenggunaLain(
            $judul,
            $pesan,
            'success',
            '/transaksi',
            auth()->id()
        );

        $alur = redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');

        return $peringatanSaldo
            ? $alur->with('error', 'Peringatan: pengeluaran ini membuat saldo kas menjadi negatif.')
            : $alur;
    }


    // =========================================
    // MENAMPILKAN DETAIL TRANSAKSI
    // =========================================

    public function show(Transaksi $transaksi)
    {
        $transaksi->load([
            'kas',
            'kategori',
            'kegiatan',
            'user'
        ]);

        return view('transaksi.show', compact('transaksi'));
    }


    // =========================================
    // FORM EDIT TRANSAKSI
    // =========================================

    public function edit(Transaksi $transaksi)
    {
        $kas = Kas::where('status_aktif', true)
            ->orWhere('id', $transaksi->kas_id)
            ->get();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        $kegiatans = Kegiatan::orderBy('nama_kegiatan')->get();

        return view('transaksi.edit', compact(
            'transaksi',
            'kas',
            'kategoris',
            'kegiatans'
        ));
    }


    // =========================================
    // MEMPERBARUI TRANSAKSI
    // =========================================

    public function update(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'kas_id' => 'required|exists:kas,id',
            'kategori_id' => 'required|exists:kategori,id',
            'kegiatan_id' => 'nullable|exists:kegiatan,id',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric|gt:0',
            'sumber_atau_tujuan' => 'required|string|max:150',
            'keterangan' => 'nullable|string',
            'bukti_transaksi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $kategori = Kategori::findOrFail($validated['kategori_id']);

        if ($kategori->jenis !== $validated['jenis']) {
            return back()->withInput()->withErrors([
                'kategori_id' => 'Jenis kategori harus sesuai dengan jenis transaksi.'
            ]);
        }

        $kas = Kas::where(function ($query) use ($transaksi) {
            $query->where('status_aktif', true)
                ->orWhere('id', $transaksi->kas_id);
        })
        ->whereKey($validated['kas_id'])
        ->firstOrFail();

        $saldoSaatIni = (float) $kas->saldo_awal
            + (float) $kas->transaksi()
                ->where('jenis', 'pemasukan')
                ->sum('jumlah')
            - (float) $kas->transaksi()
                ->where('jenis', 'pengeluaran')
                ->sum('jumlah');

        // Mengeluarkan pengaruh transaksi lama
        // jika transaksi masih menggunakan kas yang sama
        if ($transaksi->kas_id == $kas->id) {
            if ($transaksi->jenis === 'pemasukan') {
                $saldoSaatIni -= (float) $transaksi->jumlah;
            } else {
                $saldoSaatIni += (float) $transaksi->jumlah;
            }
        }

        // Validasi saldo
        $peringatanSaldo = $validated['jenis'] === 'pengeluaran'
            && (float) $validated['jumlah'] > $saldoSaatIni;

        // Upload bukti transaksi baru
        if ($request->hasFile('bukti_transaksi')) {
            $fileLama = $transaksi->bukti_transaksi;

            $fileBaru = $request->file('bukti_transaksi')
                ->store('bukti-transaksi', 'local');
            $validated['bukti_transaksi'] = $fileBaru;
            if ($fileLama) {
                Storage::disk('local')->delete($fileLama);
                Storage::disk('public')->delete($fileLama);
            }
        } else {
            unset($validated['bukti_transaksi']);
        }

        // Simpan perubahan
        // OI-01: riwayat perubahan tercatat (NFR-10)
        DB::transaction(function () use ($transaksi, $validated) {
            TransaksiLog::create([
                'transaksi_id' => $transaksi->id,
                'user_id' => auth()->id(),
                'aksi' => 'ubah',
                'data_lama' => $transaksi->only(['kas_id', 'kategori_id', 'kegiatan_id', 'jenis', 'tanggal', 'jumlah', 'keterangan']),
                'data_baru' => collect($validated)->except('bukti_transaksi')->all(),
            ]);
            $transaksi->update($validated);
        });

        // =====================================
        // NOTIFIKASI OTOMATIS TRANSAKSI DIUBAH
        // =====================================

        $pesan = 'Transaksi ' . $transaksi->jenis
            . ' sebesar Rp ' . number_format(
                $transaksi->jumlah,
                0,
                ',',
                '.'
            )
            . ' telah diperbarui. Keterangan: '
            . ($transaksi->keterangan ?: 'Tidak ada keterangan');

        NotifikasiService::kirimKePenggunaLain(
            'Transaksi Diperbarui',
            $pesan,
            'warning',
            '/transaksi',
            auth()->id()
        );

        $alur = redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi berhasil diperbarui.');

        return $peringatanSaldo
            ? $alur->with('error', 'Peringatan: pengeluaran ini membuat saldo kas menjadi negatif.')
            : $alur;
    }


    // =========================================
    // MENGHAPUS TRANSAKSI
    // =========================================

    public function destroy(Transaksi $transaksi)
    {
        // Simpan informasi transaksi sebelum dihapus
        $jenis = $transaksi->jenis;

        $jumlah = $transaksi->jumlah;

        $keterangan = $transaksi->keterangan;

        // =====================================
        // NOTIFIKASI OTOMATIS TRANSAKSI DIHAPUS
        // =====================================

        $pesan = 'Transaksi ' . $jenis
            . ' sebesar Rp ' . number_format(
                $jumlah,
                0,
                ',',
                '.'
            )
            . ' telah dihapus. Keterangan: '
            . ($keterangan ?: 'Tidak ada keterangan');

        NotifikasiService::kirimKePenggunaLain(
            'Transaksi Dihapus',
            $pesan,
            'danger',
            '/transaksi',
            auth()->id()
        );

        // Hapus file bukti transaksi
        if ($transaksi->bukti_transaksi) {
            Storage::disk('local')->delete($transaksi->bukti_transaksi);
            Storage::disk('public')->delete($transaksi->bukti_transaksi);
        }

        // Hapus data transaksi, riwayat tercatat (OI-01)
        DB::transaction(function () use ($transaksi) {
            TransaksiLog::create([
                'transaksi_id' => $transaksi->id,
                'user_id' => auth()->id(),
                'aksi' => 'hapus',
                'data_lama' => $transaksi->only(['kas_id', 'kategori_id', 'kegiatan_id', 'jenis', 'tanggal', 'jumlah', 'keterangan']),
                'data_baru' => null,
            ]);
            $transaksi->delete();
        });

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    // =========================================
    // BUKTI TRANSAKSI (hanya pengguna login; NFR-03, FR-17)
    // =========================================

    public function bukti(Transaksi $transaksi)
    {
        $path = $transaksi->bukti_transaksi;

        abort_unless($path, 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->response($path);
            }
        }

        abort(404);
    }
}
