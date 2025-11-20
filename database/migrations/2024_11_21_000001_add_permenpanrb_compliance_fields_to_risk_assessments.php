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
            // Tambahan field sesuai PermenPANRB No. 5/2020
            // tentang Manajemen Risiko SPBE
            
            // Kontrol yang sudah ada saat ini (existing control)
            $table->text('kontrol_yang_ada')->nullable()->after('sistem_pengendalian');
            
            // Tingkat risiko saat ini hasil dari assessment
            $table->enum('tingkat_risiko_saat_ini', [
                'sangat rendah',
                'rendah',
                'sedang',
                'tinggi',
                'sangat tinggi'
            ])->nullable()->after('keputusan_penanganan');
            
            // Pemilik risiko (bisa berbeda dengan PIC)
            // Pemilik = yang bertanggung jawab atas risiko
            // PIC = yang melaksanakan penanganan
            $table->string('pemilik_risiko')->nullable()->after('pic_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('risk_assessments', function (Blueprint $table) {
            $table->dropColumn([
                'kontrol_yang_ada',
                'tingkat_risiko_saat_ini',
                'pemilik_risiko'
            ]);
        });
    }
};
