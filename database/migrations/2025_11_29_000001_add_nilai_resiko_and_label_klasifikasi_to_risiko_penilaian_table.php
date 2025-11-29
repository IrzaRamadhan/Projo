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
        if (Schema::hasTable('risiko_penilaian')) {
            Schema::table('risiko_penilaian', function (Blueprint $table) {
                if (! Schema::hasColumn('risiko_penilaian', 'nilai_resiko')) {
                    // integer (INT(11)) in MySQL
                    $table->integer('nilai_resiko')->nullable()->after('level_kemungkinan_id');
                }
                if (! Schema::hasColumn('risiko_penilaian', 'label_klasifikasi')) {
                    $table->string('label_klasifikasi', 255)->nullable()->after('nilai_resiko');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('risiko_penilaian')) {
            Schema::table('risiko_penilaian', function (Blueprint $table) {
                if (Schema::hasColumn('risiko_penilaian', 'label_klasifikasi')) {
                    $table->dropColumn('label_klasifikasi');
                }
                if (Schema::hasColumn('risiko_penilaian', 'nilai_resiko')) {
                    $table->dropColumn('nilai_resiko');
                }
            });
        }
    }
};
