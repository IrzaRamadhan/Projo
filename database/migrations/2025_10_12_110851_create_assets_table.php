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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('kode_bmd')->nullable()->comment('Kode Barang Milik Daerah');
            $table->string('nomor_seri')->nullable()->comment('Nomor seri perangkat');
            $table->string('nama_asset')->comment('Nama aset (misal: Laptop Lenovo ThinkPad X230)');
            $table->foreignId('unit_kerja_id')->constrained('unit_kerja')->comment('Unit kerja yang memiliki asset (setiap unit_kerja memiliki dinas_id)');
            $table->enum('kategori', ['ti', 'non-ti'])->comment('Kategori: TI atau Non-TI');
            $table->foreignId('lokasi_id')->constrained('lokasis');
            $table->date('tanggal_pemeliharaan')->nullable()->comment('Tanggal pemeliharaan terakhir atau terjadwal');
            $table->enum('periode_pemeliharaan', ['3', '6', '12'])->nullable()->comment('Periode pemeliharaan dalam bulan');
            $table->enum('status', ['pending', 'ditolak', 'aktif', 'pemeliharaan', 'non_aktif', 'dihapus'])->default('pending')->comment('Status asset dalam business flow');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            // Add indexes for better performance
            $table->index('kode_bmd');
            $table->index('nomor_seri');
            $table->index('nama_asset');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
