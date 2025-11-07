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
        // Some earlier attempts created a partial asset_sdms table. Ensure a clean state before creating via proper migration.
        if (Schema::hasTable('asset_sdms')) {
            Schema::dropIfExists('asset_sdms');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // noop
    }
};
