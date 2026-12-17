<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // CHECK ditegakkan MySQL mulai versi 8.0.16 (Perancangan Basis Data, bagian 3.4).
    // Dilewati pada SQLite (lingkungan pengujian); validasi aplikasi (gt:0) tetap berlaku.
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE transaksi ADD CONSTRAINT chk_transaksi_jumlah CHECK (jumlah > 0)');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE transaksi DROP CHECK chk_transaksi_jumlah');
        }
    }
};
