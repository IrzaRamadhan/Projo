<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * F2.2 Pencatatan riwayat pemeliharaan (jadwal, realisasi, vendor, biaya, catatan teknis)
     */
    public function up(): void
    {
        Schema::create('asset_maintenance_logs', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke asset
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
            
            // Jadwal & Realisasi
            $table->date('tanggal_jadwal')->comment('Tanggal kapan pemeliharaan dijadwalkan');
            $table->date('tanggal_realisasi')->comment('Tanggal kapan pemeliharaan selesai dilakukan');
            
            // Vendor (opsional - bisa dikerjakan internal)
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->onDelete('set null');
            
            // Biaya
            $table->decimal('biaya', 15, 2)->nullable()->default(0)->comment('Biaya pemeliharaan dalam Rupiah');
            
            // Catatan Teknis
            $table->text('catatan_teknis')->comment('Detail pemeliharaan, komponen yang diganti, kondisi, dll');
            
            // Jenis Pemeliharaan
            $table->enum('jenis_pemeliharaan', ['terjadwal', 'insidental'])
                  ->default('terjadwal')
                  ->comment('Terjadwal=Rutin/Preventif, Insidental=Mendadak/Darurat');
            
            // Bukti (dokumen/foto)
            $table->string('bukti')->nullable()->comment('Path file bukti pemeliharaan (PDF/JPG/PNG)');
            
            // Teknisi/PIC
            $table->string('teknisi')->nullable()->comment('Nama teknisi yang mengerjakan');
            
            // Status pemeliharaan
            $table->enum('status', ['dijadwalkan', 'selesai', 'dibatalkan'])->default('selesai');
            
            // Audit trail
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('asset_id');
            $table->index('tanggal_jadwal');
            $table->index('tanggal_realisasi');
            $table->index('jenis_pemeliharaan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_maintenance_logs');
    }
};
