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
        Schema::create('risk_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', [
                'kategori_risiko',
                'area_dampak',
                'level_possibility',
                'level_impact'
            ]);
            $table->integer('value')->nullable()->comment('Skor level untuk level_possibility dan level_impact (1-5)');
            $table->text('description')->nullable();
            $table->integer('order_index')->default(0)->comment('Urutan tampilan');
            $table->integer('selera_risiko_min')->nullable()->comment('Minimum selera risiko untuk kategori_risiko');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Index untuk performa query
            $table->index(['type', 'is_active']);
            $table->index('order_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risk_settings');
    }
};
