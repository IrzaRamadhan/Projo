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
        Schema::create('faq_bantuan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_id')->nullable()->comment('ID role yang terkait dengan FAQ ini');
            $table->string('pertanyaan');
            $table->text('jawaban');
            $table->string('kategori')->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faq_bantuan');
    }
};
