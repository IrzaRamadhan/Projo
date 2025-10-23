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
        Schema::table('users', function (Blueprint $table) {
            // Status verifikasi: menunggu_verifikasi, disetujui, ditolak
            $table->enum('status_verifikasi', ['menunggu_verifikasi', 'disetujui', 'ditolak'])->default('menunggu_verifikasi')->after('status');
            
            // Jenis aksi yang diminta: tambah, ubah, hapus, reset_akses
            $table->enum('aksi_type', ['tambah', 'ubah', 'hapus', 'reset_akses'])->nullable()->after('status_verifikasi');
            
            // ID verifikator (Admin Kota/Diskominfo)
            $table->foreignId('verifikator_id')->nullable()->constrained('users')->onDelete('set null')->after('aksi_type');
            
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
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['verifikator_id']);
            $table->dropColumn(['status_verifikasi', 'aksi_type', 'verifikator_id', 'tanggal_verifikasi', 'catatan_verifikasi']);
        });
    }
};
