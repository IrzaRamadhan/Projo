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
        Schema::create('risk_matrix_configs', function (Blueprint $table) {
            $table->id();
            $table->integer('level_possibility')->comment('Level kemungkinan (1-5)');
            $table->integer('level_impact')->comment('Level dampak (1-5)');
            $table->integer('besaran_risiko')->comment('Hasil perkalian: possibility * impact (1-25)');
            $table->string('risk_category')->nullable()->comment('Kategori: Rendah, Sedang, Tinggi, Sangat Tinggi');
            $table->string('color_code')->nullable()->comment('Kode warna untuk visualisasi');
            $table->timestamps();
            
            // Unique constraint untuk kombinasi level
            $table->unique(['level_possibility', 'level_impact'], 'unique_risk_combination');
            
            // Index untuk performa query
            $table->index('besaran_risiko');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risk_matrix_configs');
    }
};
