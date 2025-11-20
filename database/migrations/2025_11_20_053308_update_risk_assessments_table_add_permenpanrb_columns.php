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
        Schema::table('risk_assessments', function (Blueprint $table) {
            // Kolom baru sesuai PermenPANRB (skip asset_id karena sudah ada)
            if (!Schema::hasColumn('risk_assessments', 'sasaran_spbe_id')) {
                $table->foreignId('sasaran_spbe_id')->nullable()->after('asset_id')->constrained('risk_settings')->onDelete('set null')->comment('Sasaran SPBE terkait');
            }
            if (!Schema::hasColumn('risk_assessments', 'jenis_risiko')) {
                $table->enum('jenis_risiko', ['positif', 'negatif'])->default('negatif')->after('dinas_id')->comment('Jenis Risiko');
            }
            if (!Schema::hasColumn('risk_assessments', 'sistem_pengendalian')) {
                $table->text('sistem_pengendalian')->nullable()->after('dampak_risiko')->comment('Sistem Pengendalian yang ada (wajib untuk Analisis Risiko)');
            }
            if (!Schema::hasColumn('risk_assessments', 'opsi_penanganan')) {
                $table->enum('opsi_penanganan', ['mitigasi', 'transfer', 'hindari', 'terima', 'eskalasi', 'eksploitasi', 'peningkatan'])->nullable()->after('sistem_pengendalian')->comment('Opsi Penanganan Risiko');
            }
            if (!Schema::hasColumn('risk_assessments', 'keputusan_penanganan')) {
                $table->enum('keputusan_penanganan', ['ya', 'tidak'])->nullable()->after('opsi_penanganan')->comment('Apakah risiko perlu ditangani berdasarkan selera risiko');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('risk_assessments', function (Blueprint $table) {
            if (Schema::hasColumn('risk_assessments', 'sasaran_spbe_id')) {
                $table->dropForeign(['sasaran_spbe_id']);
                $table->dropColumn('sasaran_spbe_id');
            }
            if (Schema::hasColumn('risk_assessments', 'jenis_risiko')) {
                $table->dropColumn('jenis_risiko');
            }
            if (Schema::hasColumn('risk_assessments', 'sistem_pengendalian')) {
                $table->dropColumn('sistem_pengendalian');
            }
            if (Schema::hasColumn('risk_assessments', 'opsi_penanganan')) {
                $table->dropColumn('opsi_penanganan');
            }
            if (Schema::hasColumn('risk_assessments', 'keputusan_penanganan')) {
                $table->dropColumn('keputusan_penanganan');
            }
        });
    }
};
