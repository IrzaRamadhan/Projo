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
        Schema::table('assets', function (Blueprint $table) {
            // Fase siklus hidup aset
            $table->enum('fase_siklus_hidup', [
                'operasional',      // Asset aktif dan operasional
                'pemeliharaan',     // Asset dalam pemeliharaan
                'penghentian',      // Asset dalam proses penghentian
                'dibuang'           // Asset sudah dibuang
            ])->default('operasional')->after('status')->comment('Fase siklus hidup aset');
            
            // Tracking penghentian (decommission)
            $table->boolean('dapat_digunakan')->default(true)->comment('Asset masih bisa digunakan?')->after('fase_siklus_hidup');
            $table->foreignId('pengusul_penghentian_id')->nullable()->constrained('users')->after('dapat_digunakan')->comment('ID user yang mengusulkan penghentian');
            $table->timestamp('tanggal_usulan_penghentian')->nullable()->after('pengusul_penghentian_id')->comment('Tanggal pengajuan penghentian');
            $table->text('alasan_penghentian')->nullable()->after('tanggal_usulan_penghentian')->comment('Alasan penghentian');
            $table->enum('status_penghentian', ['diusulkan', 'diverifikasi', 'ditolak', 'otomatis_diverifikasi'])->nullable()->after('alasan_penghentian')->comment('Status penghentian');
            $table->foreignId('verifikator_penghentian_id')->nullable()->constrained('users')->after('status_penghentian')->comment('ID verifikator penghentian');
            $table->timestamp('tanggal_verifikasi_penghentian')->nullable()->after('verifikator_penghentian_id')->comment('Tanggal verifikasi penghentian');
            $table->text('catatan_verifikasi_penghentian')->nullable()->after('tanggal_verifikasi_penghentian')->comment('Catatan verifikasi penghentian');
            
            // Tracking pembuangan (disposal)
            $table->foreignId('pengusul_pembuangan_id')->nullable()->constrained('users')->after('catatan_verifikasi_penghentian')->comment('ID user yang mengusulkan pembuangan');
            $table->timestamp('tanggal_usulan_pembuangan')->nullable()->after('pengusul_pembuangan_id')->comment('Tanggal pengajuan pembuangan');
            $table->text('alasan_pembuangan')->nullable()->after('tanggal_usulan_pembuangan')->comment('Alasan pembuangan');
            $table->enum('metode_pembuangan', ['dijual', 'dihibahkan', 'dimusnahkan', 'lainnya'])->nullable()->comment('Metode pembuangan aset')->after('alasan_pembuangan');
            $table->enum('status_pembuangan', ['diusulkan', 'diverifikasi', 'ditolak', 'otomatis_diverifikasi'])->nullable()->after('metode_pembuangan')->comment('Status pembuangan');
            $table->foreignId('verifikator_pembuangan_id')->nullable()->constrained('users')->after('status_pembuangan')->comment('ID verifikator pembuangan');
            $table->timestamp('tanggal_verifikasi_pembuangan')->nullable()->after('verifikator_pembuangan_id')->comment('Tanggal verifikasi pembuangan');
            $table->text('catatan_verifikasi_pembuangan')->nullable()->after('tanggal_verifikasi_pembuangan')->comment('Catatan verifikasi pembuangan');
            $table->timestamp('tanggal_pembuangan')->nullable()->comment('Tanggal asset benar-benar dibuang')->after('catatan_verifikasi_pembuangan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropForeign(['pengusul_penghentian_id']);
            $table->dropForeign(['verifikator_penghentian_id']);
            $table->dropForeign(['pengusul_pembuangan_id']);
            $table->dropForeign(['verifikator_pembuangan_id']);
            
            $table->dropColumn([
                'fase_siklus_hidup',
                'dapat_digunakan',
                'pengusul_penghentian_id',
                'tanggal_usulan_penghentian',
                'alasan_penghentian',
                'status_penghentian',
                'verifikator_penghentian_id',
                'tanggal_verifikasi_penghentian',
                'catatan_verifikasi_penghentian',
                'pengusul_pembuangan_id',
                'tanggal_usulan_pembuangan',
                'alasan_pembuangan',
                'metode_pembuangan',
                'status_pembuangan',
                'verifikator_pembuangan_id',
                'tanggal_verifikasi_pembuangan',
                'catatan_verifikasi_pembuangan',
                'tanggal_pembuangan',
            ]);
        });
    }
};
