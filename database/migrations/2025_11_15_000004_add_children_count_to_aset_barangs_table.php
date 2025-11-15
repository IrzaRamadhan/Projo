<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('asset_barangs', function (Blueprint $table) {
            if (!Schema::hasColumn('asset_barangs', 'children_count')) {
                $table->unsignedInteger('children_count')->default(0)->after('is_child');
                $table->index('children_count', 'idx_asset_barangs_children_count');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('asset_barangs', function (Blueprint $table) {
            if (Schema::hasColumn('asset_barangs', 'children_count')) {
                $table->dropIndex('idx_asset_barangs_children_count');
                $table->dropColumn('children_count');
            }
        });
    }
};
