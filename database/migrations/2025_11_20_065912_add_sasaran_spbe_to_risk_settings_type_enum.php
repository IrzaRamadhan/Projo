<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE risk_settings MODIFY COLUMN type ENUM('kategori_risiko', 'area_dampak', 'level_possibility', 'level_impact', 'sasaran_spbe')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE risk_settings MODIFY COLUMN type ENUM('kategori_risiko', 'area_dampak', 'level_possibility', 'level_impact')");
    }
};
