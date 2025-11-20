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
        Schema::create('risk_assessments', function (Blueprint $table) {
            $table->id();
            $table->string('judul_risiko');
            $table->text('deskripsi_risiko');
            
            // Foreign keys
            $table->foreignId('dinas_id')->constrained('dinas')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Pembuat penilaian
            $table->foreignId('area_dampak_id')->nullable()->constrained('risk_settings')->onDelete('set null');
            $table->foreignId('level_kemungkinan_id')->nullable()->constrained('risk_settings')->onDelete('set null');
            $table->foreignId('level_dampak_id')->nullable()->constrained('risk_settings')->onDelete('set null');
            
            // Calculated fields
            $table->integer('besaran_risiko')->nullable(); // level_kemungkinan * level_dampak
            $table->foreignId('kategori_risiko_id')->nullable()->constrained('risk_settings')->onDelete('set null');
            
            // Risk details
            $table->text('penyebab_risiko')->nullable();
            $table->text('dampak_risiko')->nullable();
            $table->text('mitigasi_risiko')->nullable();
            $table->text('rencana_tindak_lanjut')->nullable();
            
            // PIC and timeline
            $table->foreignId('pic_id')->nullable()->constrained('users')->onDelete('set null'); // Penanggung jawab mitigasi
            $table->date('target_date')->nullable();
            
            // Status
            $table->enum('status', ['draft', 'active', 'mitigated', 'closed'])->default('draft');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('dinas_id');
            $table->index('user_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risk_assessments');
    }
};
