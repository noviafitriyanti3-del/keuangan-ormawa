<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\StatistikController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\TransaksiController;

// ==================================================
// HALAMAN UTAMA
// ==================================================

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ==================================================
// HALAMAN YANG MEMBUTUHKAN LOGIN
// Hak akses ditegakkan di server oleh middleware "role" (FR-03, FR-27, NFR-02):
//   - menolak akun nonaktif (FR-04)
//   - menolak peran yang tidak berwenang dengan 403
// Menyembunyikan menu di tampilan hanya untuk kenyamanan.
// ==================================================

Route::middleware(['auth'])->group(function () {

    // ----------------------------------------------
    // BENDAHARA: kelola transaksi, kas, dan kategori
    // (didaftarkan lebih dulu agar /transaksi/create tidak dianggap {transaksi})
    // ----------------------------------------------
    Route::middleware('role:bendahara')->group(function () {
        Route::resource('transaksi', TransaksiController::class)->except(['index', 'show']);
        Route::resource('kas', KasController::class)->except(['index', 'show'])->parameters(['kas' => 'kas']);
        Route::resource('kategori', KategoriController::class)->except(['index', 'show']);
    });

    // ----------------------------------------------
    // ADMIN: kelola anggota
    // ----------------------------------------------
    Route::middleware('role:admin')->group(function () {
        Route::patch('/anggota/{id}/status', [AnggotaController::class, 'toggleStatus'])
            ->name('anggota.status');
        Route::resource('anggota', AnggotaController::class)->except(['show', 'destroy']);
    });

    // ----------------------------------------------
    // ADMIN dan BENDAHARA
    // ----------------------------------------------
    Route::middleware('role:admin,bendahara')->group(function () {
        Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
        Route::resource('kegiatan', KegiatanController::class)->except(['show']);

        // OI-06: unduhan bukti hanya untuk peran berwenang (NFR-03, FR-17)
        Route::get('/transaksi/{transaksi}/bukti', [TransaksiController::class, 'bukti'])
            ->name('transaksi.bukti');

        Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
        Route::get('/laporan/{id}/pdf', [LaporanController::class, 'downloadPdf'])
            ->whereNumber('id')
            ->name('laporan.pdf');
    });

    // ----------------------------------------------
    // SEMUA PERAN YANG LOGIN (Anggota: baca saja, FR-26)
    // ----------------------------------------------
    Route::middleware('role:admin,bendahara,anggota')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('transaksi', TransaksiController::class)->only(['index', 'show']);
        Route::get('/kas', [KasController::class, 'index'])->name('kas.index');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/riwayat', [LaporanController::class, 'riwayat'])->name('laporan.riwayat');
        Route::get('/laporan/{id}', [LaporanController::class, 'show'])
            ->whereNumber('id')
            ->name('laporan.show');

        // REST API sederhana, hanya untuk pengguna terautentikasi (FR-32)
        Route::get('/api/statistik/bulanan', [StatistikController::class, 'bulanan'])
            ->name('api.statistik.bulanan');

        Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
        Route::patch('/notifikasi/baca-semua', [NotifikasiController::class, 'tandaiSemuaDibaca'])
            ->name('notifikasi.bacaSemua');
        Route::patch('/notifikasi/{id}/dibaca', [NotifikasiController::class, 'tandaiDibaca'])
            ->name('notifikasi.dibaca');
        Route::delete('/notifikasi/{id}', [NotifikasiController::class, 'destroy'])
            ->name('notifikasi.destroy');
    });
});

// ==================================================
// AUTHENTICATION (registrasi publik ditutup; akun dibuat oleh Admin)
// ==================================================

require __DIR__.'/auth.php';
