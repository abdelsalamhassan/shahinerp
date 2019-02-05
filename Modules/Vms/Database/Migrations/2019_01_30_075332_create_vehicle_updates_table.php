<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVehicleUpdatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicle_updates', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('vehicle_id')->unsigned();
            $table->string('modified_attribute');
            $table->string('old_value')->nullable()->default(null);
            $table->string('new_value')->nullable()->default(null);
            $table->integer('old_reference')->unsigned()->nullable()->default(null);
            $table->integer('new_reference')->unsigned()->nullable()->default(null);
            $table->integer('modified_by')->unsigned();
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->foreign('modified_by')->references('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vehicle_updates');
    }
}
