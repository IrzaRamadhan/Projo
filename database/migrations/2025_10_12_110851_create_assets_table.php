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
            $table->enum('kategori', ['ti', 'non-ti']);
            $table->foreignId('sub_kategori_id')->constrained('sub_kategoris');
            $table->foreignId('lokasi_id')->constrained('lokasis');
            $table->foreignId('penanggungjawab')->constrained('users');
            $table->foreignId('unit_kerja_id')->constrained('unit_kerjas');
            $table->foreignId('vendor_id')->constrained('vendors');
            $table->date('tanggal_perolehan');
            $table->bigInteger('nilai_perolehan');
            $table->enum('kondisi', ['baik', 'rusak-ringan', 'rusak-berat']);
            $table->enum('status', ['aktif', 'maintenance', 'end-of-life', 'akan-dihapus']);
            $table->string('lampiran_file')->nullable();
            $table->string('lampiran_link')->nullable();
            $table->timestamps();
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
