<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risiko_matrix', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_kemungkinan_id')->constrained('level_kemungkinan_risiko')->onDelete('cascade');
            $table->foreignId('level_dampak_id')->constrained('level_dampak_risiko')->onDelete('cascade');
            $table->integer('besaran');
            $table->string('klasifikasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risiko_matrix');
    }
};
