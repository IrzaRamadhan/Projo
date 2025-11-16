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
        Schema::create('asset_sdm_sertifikats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_sdm_id')->constrained('asset_sdms')->onDelete('cascade');
            $table->foreignId('kompetensi_id')->constrained('kompetensis')->onDelete('cascade');
            $table->string('nama')->comment('Nama sertifikat');
            $table->string('lampiran')->nullable()->comment('Path file sertifikat (max 2MB)');
            $table->timestamps();
            
            $table->index('asset_sdm_id');
            $table->index('kompetensi_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_sdm_sertifikats');
    }
};
