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
                // add nullable created_by FK to users
                $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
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
                // drop foreign key then column
                if (Schema::hasColumn('risiko_penilaian', 'created_by')) {
                    $table->dropForeign(['created_by']);
                    $table->dropColumn('created_by');
                }
            });
        }
    }
};
