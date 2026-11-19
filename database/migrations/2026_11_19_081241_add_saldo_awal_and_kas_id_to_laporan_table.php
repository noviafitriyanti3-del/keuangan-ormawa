<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            $table->decimal('saldo_awal', 15, 2)
                  ->default(0)
                  ->after('periode_selesai');

            $table->foreignId('kas_id')
                  ->nullable()
                  ->after('user_id')
                  ->constrained('kas')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            $table->dropForeign(['kas_id']);
            $table->dropColumn(['kas_id', 'saldo_awal']);
        });
    }
};