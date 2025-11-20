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
        Schema::create('asset_risks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->enum('jenis_risiko', ['positif', 'negatif'])->default('negatif');
            $table->text('kejadian')->comment('Deskripsi kejadian risiko');
            $table->text('penyebab')->nullable()->comment('Penyebab risiko');
            $table->text('dampak')->nullable()->comment('Dampak dari risiko');
            
            // Foreign keys ke risk_settings
            $table->foreignId('risk_setting_kategori_id')
                ->nullable()
                ->constrained('risk_settings')
                ->nullOnDelete()
                ->comment('FK ke kategori_risiko di risk_settings');
            
            $table->foreignId('risk_setting_area_dampak_id')
                ->nullable()
                ->constrained('risk_settings')
                ->nullOnDelete()
                ->comment('FK ke area_dampak di risk_settings');
            
            // Skor yang dipilih user
            $table->integer('level_kemungkinan')->comment('Skor 1-5');
            $table->integer('level_dampak')->comment('Skor 1-5');
            
            // Hasil kalkulasi otomatis
            $table->integer('besaran_risiko')->comment('Hasil perhitungan: level_kemungkinan * level_dampak');
            $table->enum('keputusan_penanganan', ['ya', 'tidak'])->comment('Perlu ditangani atau tidak');
            
            // Prioritas penanganan
            $table->integer('prioritas')->default(0)->comment('Urutan prioritas penanganan');
            
            // Informasi penanganan (opsional)
            $table->text('rencana_penanganan')->nullable();
            $table->date('target_penanganan')->nullable();
            $table->enum('status_penanganan', ['belum_ditangani', 'dalam_proses', 'selesai'])->default('belum_ditangani');
            
            // Audit trail
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            
            // Index untuk performa query
            $table->index(['asset_id', 'jenis_risiko']);
            $table->index('besaran_risiko');
            $table->index('keputusan_penanganan');
            $table->index('status_penanganan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_risks');
    }
};
