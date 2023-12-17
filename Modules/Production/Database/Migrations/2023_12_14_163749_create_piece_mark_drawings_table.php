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
        Schema::create('piece_mark_drawings', function (Blueprint $table) {
            $table->id();
            $table->integer('job_id')->unsigned();
            $table->integer('zone_id')->unsigned();
            $table->integer('building_id')->unsigned();
            $table->text('file_path');
            $table->string('piece_mark_name');
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->foreign('job_id')->references('id')->on('jobs');
            $table->foreign('zone_id')->references('id')->on('zones');
            $table->foreign('building_id')->references('id')->on('buildings');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('piece_mark_drawings');
    }
};
