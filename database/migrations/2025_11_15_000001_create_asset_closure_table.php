<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetClosureTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_closure', function (Blueprint $table) {
            $table->unsignedBigInteger('ancestor_id');
            $table->unsignedBigInteger('descendant_id');
            $table->unsignedInteger('depth')->default(0)->comment('0=self, 1=direct child, ...');
            $table->timestamps();

            // composite primary to ensure uniqueness
            $table->primary(['ancestor_id', 'descendant_id']);

            // indexes
            $table->index('descendant_id');

            // foreign keys to assets table
            $table->foreign('ancestor_id')->references('id')->on('assets')->onDelete('cascade');
            $table->foreign('descendant_id')->references('id')->on('assets')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('asset_closure');
    }
}
