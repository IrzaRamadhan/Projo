<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('asset_sdms', function (Blueprint $table) {
            $table->date('last_maintenance_date')->nullable()->after('catatan')->comment('Tanggal pemeliharaan terakhir');
            $table->date('next_maintenance_date')->nullable()->after('last_maintenance_date')->comment('Tanggal pemeliharaan berikutnya (1 tahun dari last_maintenance)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_sdms', function (Blueprint $table) {
            $table->dropColumn(['last_maintenance_date', 'next_maintenance_date']);
        });
    }
};
