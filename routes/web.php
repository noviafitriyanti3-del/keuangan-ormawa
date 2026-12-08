
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\NotifikasiController;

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

    // ==================================================
    // DASHBOARD
    // ==================================================

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // ==================================================
    // TRANSAKSI KEUANGAN
    // ==================================================

    Route::resource('transaksi', TransaksiController::class);


    // ==================================================
    // DATA KAS
    // ==================================================

    Route::resource('kas', KasController::class);


    // ==================================================
    // KATEGORI TRANSAKSI
    // ==================================================

    Route::resource('kategori', KategoriController::class);


    // ==================================================
    // LAPORAN KEUANGAN
    // ==================================================

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/pdf', [LaporanController::class, 'downloadPdf'])
        ->name('laporan.pdf');


    // ==================================================
    // DATA ANGGOTA
    // ==================================================

    // Hanya Admin yang boleh mengelola pengguna.
    Route::middleware('role:admin')->group(function () {

        // Aktifkan / nonaktifkan akun
        Route::patch('/anggota/{id}/status', [AnggotaController::class, 'toggleStatus'])
            ->name('anggota.status');

        // CRUD anggota (tanpa show & destroy karena tidak ada di controller)
        Route::resource('anggota', AnggotaController::class)
            ->except(['show', 'destroy']);
    });


    // ==================================================
    // NOTIFIKASI
    // ==================================================

    // Menampilkan daftar notifikasi
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
        ->name('notifikasi.index');

    // Menandai semua notifikasi sudah dibaca
    Route::patch('/notifikasi/baca-semua', [NotifikasiController::class, 'tandaiSemuaDibaca'])
        ->name('notifikasi.bacaSemua');

    // Menandai satu notifikasi sudah dibaca
    Route::patch('/notifikasi/{id}/dibaca', [NotifikasiController::class, 'tandaiDibaca'])
        ->name('notifikasi.dibaca');

    // Menghapus notifikasi
    Route::delete('/notifikasi/{id}', [NotifikasiController::class, 'destroy'])
        ->name('notifikasi.destroy');

});


// ==================================================
// AUTHENTICATION
// ==================================================

require __DIR__.'/auth.php';
