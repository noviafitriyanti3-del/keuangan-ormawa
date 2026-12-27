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
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiController;

// ==================================================
// HALAMAN UTAMA
// ==================================================

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ==================================================
// HALAMAN YANG MEMBUTUHKAN LOGIN
// ==================================================

Route::middleware(['auth'])->group(function () {

    // ----------------------------------------------
    // PROFIL: SEMUA PENGGUNA YANG SUDAH LOGIN
    // ----------------------------------------------

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // ----------------------------------------------
    // BENDAHARA: KELOLA TRANSAKSI, KAS, DAN KATEGORI
    // ----------------------------------------------

    Route::middleware('role:bendahara')->group(function () {

        Route::resource('transaksi', TransaksiController::class)
            ->except(['index', 'show']);

        Route::resource('kas', KasController::class)
            ->except(['index', 'show'])
            ->parameters(['kas' => 'kas']);

        Route::resource('kategori', KategoriController::class)
            ->except(['index', 'show']);
    });

    // ----------------------------------------------
    // ADMIN: KELOLA ANGGOTA
    // ----------------------------------------------

    Route::middleware('role:admin')->group(function () {

        Route::patch('/anggota/{id}/status', [AnggotaController::class, 'toggleStatus'])
            ->name('anggota.status');

        Route::resource('anggota', AnggotaController::class)
            ->except(['show', 'destroy']);
    });

    // ----------------------------------------------
    // ADMIN DAN BENDAHARA
    // ----------------------------------------------

    Route::middleware('role:admin,bendahara')->group(function () {

        Route::get('/kategori', [KategoriController::class, 'index'])
            ->name('kategori.index');

        Route::resource('kegiatan', KegiatanController::class)
            ->except(['show']);

        // Unduhan bukti transaksi
        Route::get('/transaksi/{transaksi}/bukti', [TransaksiController::class, 'bukti'])
            ->name('transaksi.bukti');

        // Laporan
        Route::post('/laporan', [LaporanController::class, 'store'])
            ->name('laporan.store');

        Route::get('/laporan/{id}/pdf', [LaporanController::class, 'downloadPdf'])
            ->whereNumber('id')
            ->name('laporan.pdf');
    });

    // ----------------------------------------------
    // SEMUA PERAN YANG LOGIN
    // ADMIN, BENDAHARA, ANGGOTA
    // ----------------------------------------------

    Route::middleware('role:admin,bendahara,anggota')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('transaksi', TransaksiController::class)
            ->only(['index', 'show']);

        Route::get('/kas', [KasController::class, 'index'])
            ->name('kas.index');

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/riwayat', [LaporanController::class, 'riwayat'])
            ->name('laporan.riwayat');

        Route::get('/laporan/{id}', [LaporanController::class, 'show'])
            ->whereNumber('id')
            ->name('laporan.show');

        // API Statistik
        Route::get('/api/statistik/bulanan', [StatistikController::class, 'bulanan'])
            ->name('api.statistik.bulanan');

        // Notifikasi
        Route::get('/notifikasi', [NotifikasiController::class, 'index'])
            ->name('notifikasi.index');

        Route::patch('/notifikasi/baca-semua', [NotifikasiController::class, 'tandaiSemuaDibaca'])
            ->name('notifikasi.bacaSemua');

        Route::patch('/notifikasi/{id}/dibaca', [NotifikasiController::class, 'tandaiDibaca'])
            ->name('notifikasi.dibaca');

        Route::delete('/notifikasi/{id}', [NotifikasiController::class, 'destroy'])
            ->name('notifikasi.destroy');
    });
});

// ==================================================
// AUTHENTICATION
// ==================================================

require __DIR__.'/auth.php';
