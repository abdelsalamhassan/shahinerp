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
        Schema::create('technical_upload_requests', function (Blueprint $table) {
            $table->id();
            $table->string('job_name');
            $table->string('zone_name');
            $table->string('building_name');
            $table->text('notes');
            $table->string('status')->default('open');
            $table->integer('created_by')->unsigned();
            $table->integer('closed_by')->unsigned()->nullable()->default(null);
            $table->dateTime('closed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('closed_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('technical_upload_requests');
    }
};
