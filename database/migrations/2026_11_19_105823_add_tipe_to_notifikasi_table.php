
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('notifikasi', 'tipe')) {
            Schema::table('notifikasi', function (Blueprint $table) {
                $table->string('tipe')->default('info')->after('pesan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('notifikasi', 'tipe')) {
            Schema::table('notifikasi', function (Blueprint $table) {
                $table->dropColumn('tipe');
            });
        }
    }
};
