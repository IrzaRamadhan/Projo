<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risiko_penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->nullable()->constrained('assets')->onDelete('set null');
            $table->string('jenis')->nullable();
            $table->text('kejadian')->nullable();
            $table->text('penyebab')->nullable();
            $table->foreignId('kategori_risiko_id')->nullable()->constrained('kategori_risiko')->onDelete('set null');
            $table->foreignId('area_dampak_id')->nullable()->constrained('area_dampak_risiko')->onDelete('set null');
            $table->text('pengendalian')->nullable();
            $table->foreignId('level_dampak_id')->nullable()->constrained('level_dampak_risiko')->onDelete('set null');
            $table->foreignId('level_kemungkinan_id')->nullable()->constrained('level_kemungkinan_risiko')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risiko_penilaian');
    }
};
