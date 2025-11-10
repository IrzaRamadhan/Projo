<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * SPRINT-2: Maintenance Enhancement
     * Menambahkan field untuk mendukung:
     * 1. Pemeliharaan insidental dengan data lengkap
     * 2. Parent-child asset relationship
     * 3. Tracking pemeliharaan terjadwal vs insidental
     */
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            // Parent-child relationship untuk asset
            $table->foreignId('parent_id')
                ->nullable()
                ->after('id')
                ->constrained('assets')
                ->onDelete('cascade')
                ->comment('ID parent asset (untuk child components)');
            
            // Field maintenance insidental
            $table->decimal('harga_pemeliharaan', 15, 2)
                ->nullable()
                ->after('periode_pemeliharaan')
                ->comment('Biaya pemeliharaan terakhir');
            
            $table->text('keterangan_pemeliharaan')
                ->nullable()
                ->after('harga_pemeliharaan')
                ->comment('Keterangan/catatan pemeliharaan');
            
            $table->string('bukti_pemeliharaan')
                ->nullable()
                ->after('keterangan_pemeliharaan')
                ->comment('File path bukti pemeliharaan (foto/dokumen)');
            
            $table->boolean('is_scheduled_maintenance')
                ->default(false)
                ->after('bukti_pemeliharaan')
                ->comment('Apakah pemeliharaan dijadwalkan (true) atau insidental (false)');
            
            $table->timestamp('tanggal_pemeliharaan_selesai')
                ->nullable()
                ->after('tanggal_pemeliharaan')
                ->comment('Tanggal pemeliharaan selesai dilakukan');
            
            $table->timestamp('notifikasi_pemeliharaan_terkirim')
                ->nullable()
                ->after('is_scheduled_maintenance')
                ->comment('Timestamp notifikasi pemeliharaan terjadwal terkirim');
            
            // Index untuk performance
            $table->index('parent_id');
            $table->index(['tanggal_pemeliharaan', 'is_scheduled_maintenance']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropIndex(['parent_id']);
            $table->dropIndex(['tanggal_pemeliharaan', 'is_scheduled_maintenance']);
            
            $table->dropColumn([
                'parent_id',
                'harga_pemeliharaan',
                'keterangan_pemeliharaan',
                'bukti_pemeliharaan',
                'is_scheduled_maintenance',
                'tanggal_pemeliharaan_selesai',
                'notifikasi_pemeliharaan_terkirim',
            ]);
        });
    }
};
