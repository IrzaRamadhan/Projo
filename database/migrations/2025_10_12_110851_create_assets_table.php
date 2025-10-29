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
            $table->string('nama_aset')->comment('Nama aset (misal: Laptop Lenovo ThinkPad X230)');
            $table->enum('kategori', ['ti', 'non-ti']);
            $table->foreignId('sub_kategori_id')->constrained('sub_kategoris');
            $table->foreignId('lokasi_id')->constrained('lokasis');
            $table->foreignId('penanggungjawab')->constrained('users');
            $table->foreignId('dinas_id')->constrained('dinas');
            $table->foreignId('vendor_id')->constrained('vendors');
            $table->date('tanggal_perolehan');
            $table->date('tanggal_pemeliharaan')->comment('Tanggal pemeliharaan terakhir atau terjadwal');
            $table->enum('periode_pemeliharaan', ['3', '6', '12'])->comment('Periode pemeliharaan dalam bulan');
            $table->bigInteger('nilai_perolehan');
            $table->enum('kondisi', ['baik', 'rusak-ringan', 'rusak-berat']);
            $table->enum('status', ['aktif', 'maintenance', 'nonaktif', 'akan-dihapus', 'pending', 'ditolak']);
            $table->string('lampiran_file')->nullable();
            $table->string('lampiran_link')->nullable();
            $table->longText('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            // Add indexes for better performance
            $table->index('kode_bmd');
            $table->index('nomor_seri');
            $table->index('nama_aset');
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
