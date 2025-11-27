<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Table for generic risk settings configuration
     * Note: Specific risk data stored in dedicated tables:
     * - kategori_risiko
     * - area_dampak_risiko  
     * - level_dampak_risiko
     * - level_kemungkinan_risiko
     */
    public function up(): void
    {
        Schema::create('risk_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // kategori_risiko, area_dampak, level_possibility, level_impact, sasaran_spbe
            $table->integer('value')->nullable();
            $table->text('description')->nullable();
            $table->text('sasaran_spbe_text')->nullable();
            $table->text('struktur_pelaksana_text')->nullable();
            $table->integer('order_index')->default(0);
            $table->integer('selera_risiko_min')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risk_settings');
    }
};
