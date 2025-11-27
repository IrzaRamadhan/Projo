<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risiko_pemangku_kebijakan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jabatan')->nullable();
            $table->string('unit_organisasi')->nullable();
            $table->string('peran')->nullable();
            $table->string('email')->nullable();
            $table->string('telepon')->nullable();
            $table->text('tanggung_jawab')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risiko_pemangku_kebijakan');
    }
};
