<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Asal dana (pemasukan) atau tujuan dana (pengeluaran), sesuai Perancangan Basis Data tabel 5.2.
    // Nullable agar data lama tetap valid; kolom wajib diisi pada validasi aplikasi.
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->string('sumber_atau_tujuan', 150)->nullable()->after('jumlah');
        });
    }

    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropColumn('sumber_atau_tujuan');
        });
    }
};
