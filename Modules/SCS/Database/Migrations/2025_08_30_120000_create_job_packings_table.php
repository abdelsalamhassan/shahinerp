<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job_packings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('job_id');
            $table->unsignedBigInteger('packing_id');
            $table->integer('quantity');
            $table->integer('added_by')->unsigned();
            $table->timestamps();

            $table->foreign('job_id')->references('id')->on('scs_jobs')->onDelete('cascade');
            $table->foreign('packing_id')->references('id')->on('scs_swp_packings')->onDelete('cascade');
            $table->foreign('added_by')->references('id')->on('users');
            $table->unique(['job_id', 'packing_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('job_packings');
    }
}; 