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
        Schema::table('assets', function (Blueprint $table) {
            // Status verifikasi: draft, menunggu_verifikasi, disetujui, ditolak
            $table->enum('status_verifikasi', ['draft', 'menunggu_verifikasi', 'disetujui', 'ditolak'])->default('draft')->after('status');
            
            // ID verifikator (Verifikator Dinas)
            $table->foreignId('verifikator_id')->nullable()->constrained('users')->onDelete('set null')->after('status_verifikasi');
            
            // Tanggal verifikasi
            $table->timestamp('tanggal_verifikasi')->nullable()->after('verifikator_id');
            
            // Catatan dari verifikator
            $table->text('catatan_verifikasi')->nullable()->after('tanggal_verifikasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropForeign(['verifikator_id']);
            $table->dropColumn(['status_verifikasi', 'verifikator_id', 'tanggal_verifikasi', 'catatan_verifikasi']);
        });
    }
};
