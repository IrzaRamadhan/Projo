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
            // Lifecycle phase tracking
            $table->enum('lifecycle_phase', [
                'operation',        // Asset aktif dan operasional
                'maintenance',      // Asset dalam pemeliharaan
                'decommission',     // Asset dalam proses deaktivasi
                'disposed'          // Asset sudah di-disposal
            ])->default('operation')->after('status');
            
            // Decommission tracking
            $table->boolean('is_useable')->default(true)->comment('Asset masih bisa digunakan?')->after('lifecycle_phase');
            $table->foreignId('decommission_proposer_id')->nullable()->constrained('users')->after('is_useable');
            $table->timestamp('decommission_proposed_at')->nullable()->after('decommission_proposer_id');
            $table->text('decommission_reason')->nullable()->after('decommission_proposed_at');
            $table->enum('decommission_status', ['pending', 'verified', 'rejected'])->nullable()->after('decommission_reason');
            
            // Disposal tracking
            $table->foreignId('disposal_proposer_id')->nullable()->constrained('users')->after('decommission_status');
            $table->timestamp('disposal_proposed_at')->nullable()->after('disposal_proposer_id');
            $table->text('disposal_reason')->nullable()->after('disposal_proposed_at');
            $table->text('disposal_method')->nullable()->comment('Metode disposal: dijual, dihibah, dimusnahkan, dll')->after('disposal_reason');
            $table->enum('disposal_status', ['pending', 'verified', 'rejected', 'completed'])->nullable()->after('disposal_method');
            $table->timestamp('disposed_at')->nullable()->comment('Tanggal asset benar-benar di-dispose')->after('disposal_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn([
                'lifecycle_phase',
                'is_useable',
                'decommission_proposer_id',
                'decommission_proposed_at',
                'decommission_reason',
                'decommission_status',
                'disposal_proposer_id',
                'disposal_proposed_at',
                'disposal_reason',
                'disposal_method',
                'disposal_status',
                'disposed_at',
            ]);
        });
    }
};
