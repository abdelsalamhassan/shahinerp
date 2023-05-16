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
        Schema::create('prepared_parts', function (Blueprint $table) {
            $table->id();
            $table->integer('job_id')->unsigned();
            $table->integer('profile_size_id')->unsigned();
            $table->integer('length_id')->unsigned();
            $table->bigInteger('grade_id')->unsigned();
            $table->integer('quantity')->unsigned();
            $table->integer('remaining')->unsigned();
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->timestamps();
            $table->softDeletes();


            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->foreign('job_id')->references('id')->on('jobs');
            $table->foreign('profile_size_id')->references('id')->on('profile_sizes');
            $table->foreign('grade_id')->references('id')->on('grades');
            $table->foreign('length_id')->references('id')->on('lengths');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('prepared_parts');
    }
};
