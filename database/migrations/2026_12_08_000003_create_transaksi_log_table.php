<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Riwayat ubah/hapus transaksi (OI-01, NFR-10). Tanpa FK ke transaksi agar log tetap ada setelah transaksi dihapus.
    public function up(): void
    {
        Schema::create('transaksi_log', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaksi_id')->index();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->enum('aksi', ['ubah', 'hapus']);
            $table->json('data_lama')->nullable();
            $table->json('data_baru')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_log');
    }
};
