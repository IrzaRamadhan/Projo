<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('kode_bmd')->unique();
            $table->string('nomor_seri')->nullable();
            $table->string('nama');
            $table->foreignId('unit_kerja_id')->nullable()->constrained('unit_kerja')->onDelete('set null');
            $table->foreignId('penanggung_jawab_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('kategori', ['ti', 'non-ti']);
            $table->enum('jenis', ['barang', 'sdm']);
            $table->dateTime('tanggal_pemeliharaan')->nullable();
            $table->dateTime('periode_pemeliharaan')->nullable();
            $table->enum('status', ['pending', 'ditolak', 'aktif', 'pemeliharaan', 'non_aktif', 'dihapus'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
