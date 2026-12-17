<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            $table->enum('jenis_periode', ['mingguan', 'bulanan', 'semester', 'kegiatan'])
                ->default('bulanan')
                ->after('kas_id');

            $table->foreignId('kegiatan_id')
                ->nullable()
                ->after('kas_id')
                ->constrained('kegiatan')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->dropForeign(['kegiatan_id']);
            }
            $table->dropColumn(['kegiatan_id', 'jenis_periode']);
        });
    }
};
