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
        Schema::table('risk_settings', function (Blueprint $table) {
            $table->text('sasaran_spbe_text')->nullable()->after('description')->comment('Deskripsi Sasaran SPBE');
            $table->text('struktur_pelaksana_text')->nullable()->after('sasaran_spbe_text')->comment('Pemilik/Koordinator Risiko');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('risk_settings', function (Blueprint $table) {
            $table->dropColumn(['sasaran_spbe_text', 'struktur_pelaksana_text']);
        });
    }
};
