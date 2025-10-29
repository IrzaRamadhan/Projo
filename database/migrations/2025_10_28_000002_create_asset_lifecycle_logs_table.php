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
        Schema::create('asset_lifecycle_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->enum('action', [
                'operation_start',
                'maintenance_start',
                'maintenance_complete',
                'decommission_proposed',
                'decommission_verified',
                'decommission_rejected',
                'disposal_proposed',
                'disposal_verified',
                'disposal_rejected',
                'disposal_completed',
                'reactivated',
                'data_updated'
            ]);
            $table->string('from_phase')->nullable();
            $table->string('to_phase')->nullable();
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable()->comment('Additional data in JSON format');
            $table->timestamps();

            // Indexes
            $table->index('asset_id');
            $table->index('action');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_lifecycle_logs');
    }
};
