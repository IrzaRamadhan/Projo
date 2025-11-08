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
        Schema::create('asset_barangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
            $table->foreignId('sub_kategori_id')->nullable()->constrained('sub_kategoris')->nullOnDelete();
            $table->foreignId('penanggung_jawab')->nullable()->constrained('users')->nullOnDelete()->comment('User ID penanggung jawab');
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->nullOnDelete();
            $table->bigInteger('nilai_perolehan')->nullable()->comment('Nilai perolehan asset dalam rupiah');
            $table->date('tanggal_perolehan')->nullable()->comment('Tanggal perolehan asset');
            $table->enum('kondisi', ['baik', 'rusak-ringan', 'rusak-berat'])->default('baik');
            $table->string('lampiran_file')->nullable()->comment('Path file lampiran');
            $table->string('lampiran_link')->nullable()->comment('Link eksternal lampiran');
            $table->longText('keterangan')->nullable();
            $table->foreignId('asset_parent_id')->nullable()->constrained('assets')->nullOnDelete()->comment('Asset parent untuk asset yang merupakan bagian dari asset lain');
            $table->timestamps();

            $table->index('asset_id');
            $table->index('penanggung_jawab');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_barangs');
    }
};
