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
            $table->string('kode_bmd')->unique()->nullable();
            $table->string('nomor_seri')->unique()->nullable();
            $table->string('nama_asset');
            $table->foreignId('unit_kerja_id')->nullable()->constrained('unit_kerja')->onDelete('set null');
            $table->string('penanggung_jawab')->nullable();
            $table->enum('kategori', ['ti', 'non-ti']);
            $table->enum('jenis', ['barang', 'sdm']);
            $table->dateTime('tanggal_pemeliharaan')->nullable();
            // Periode pemeliharaan in months (integer)
            $table->integer('periode_pemeliharaan')->nullable();
            $table->enum('status', ['pending', 'ditolak', 'aktif', 'pemeliharaan', 'non_aktif', 'dihapus'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
