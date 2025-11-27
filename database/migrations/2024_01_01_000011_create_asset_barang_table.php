<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_barang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
            $table->foreignId('sub_kategori_id')->nullable()->constrained('sub_kategori')->onDelete('set null');
            $table->foreignId('vendor_id')->nullable()->constrained('vendor')->onDelete('set null');
            $table->foreignId('lokasi_id')->nullable()->constrained('lokasi')->onDelete('set null');
            $table->decimal('nilai_perolehan', 15, 2)->nullable();
            $table->date('tanggal_perolehan')->nullable();
            $table->enum('kondisi', ['baik', 'rusak-ringan', 'rusak-berat'])->default('baik');
            $table->string('lampiran_file')->nullable();
            $table->string('lampiran_link')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('asset_parent_id')->nullable()->constrained('asset_barang')->onDelete('set null');
            $table->boolean('is_parent')->default(false);
            $table->boolean('is_child')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_barang');
    }
};
