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
        Schema::create('risk_stakeholders', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->comment('Nama stakeholder/pemangku kepentingan');
            $table->string('jabatan')->nullable()->comment('Jabatan/posisi');
            $table->string('unit_organisasi')->nullable()->comment('Unit organisasi/dinas');
            $table->enum('peran', ['pemilik_risiko', 'koordinator', 'pelaksana', 'pengawas', 'konsultan'])
                  ->comment('Peran dalam manajemen risiko');
            $table->string('email')->nullable();
            $table->string('telepon')->nullable();
            $table->text('tanggung_jawab')->nullable()->comment('Deskripsi tanggung jawab');
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            
            // Indexes
            $table->index('nama');
            $table->index('peran');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risk_stakeholders');
    }
};
