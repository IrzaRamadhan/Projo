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
        Schema::table('asset_barangs', function (Blueprint $table) {
            $table->boolean('is_parent')->default(false)->after('asset_parent_id')->comment('Menandai apakah asset ini adalah parent dari asset lain');
            $table->boolean('is_child')->default(false)->after('is_parent')->comment('Menandai apakah asset ini adalah child dari asset lain');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_barangs', function (Blueprint $table) {
            $table->dropColumn(['is_parent', 'is_child']);
        });
    }
};
