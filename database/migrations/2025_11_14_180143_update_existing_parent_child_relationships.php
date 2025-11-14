<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update is_child flag for all records that have asset_parent_id
        DB::table('asset_barangs')
            ->whereNotNull('asset_parent_id')
            ->update(['is_child' => true]);

        // Get all unique parent IDs
        $parentIds = DB::table('asset_barangs')
            ->whereNotNull('asset_parent_id')
            ->distinct()
            ->pluck('asset_parent_id');

        // Update is_parent flag for all parent assets
        foreach ($parentIds as $parentId) {
            DB::table('asset_barangs')
                ->where('asset_id', $parentId)
                ->update(['is_parent' => true]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reset all flags to false
        DB::table('asset_barangs')->update([
            'is_parent' => false,
            'is_child' => false,
        ]);
    }
};
