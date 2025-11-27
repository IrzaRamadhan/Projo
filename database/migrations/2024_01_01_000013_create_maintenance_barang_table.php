<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_barang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
            $table->foreignId('vendor_id')->nullable()->constrained('vendor')->onDelete('set null');
            $table->enum('jenis', ['insidental', 'terjadwal']);
            $table->decimal('biaya', 15, 2)->nullable();
            $table->string('bukti')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_barang');
    }
};
