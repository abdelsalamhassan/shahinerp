<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTripsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->increments('id');
            $table->date('trip_date');
            $table->integer('vehicle_driver_id')->unsigned();
            $table->integer('vehicle_id')->unsigned();
            $table->decimal('total_weight');
            $table->decimal('total_distance');
            $table->decimal('total_cost')->nullable();
            $table->string('notice')->nullable();
            $table->integer('route_id')->unsigned();
            $table->integer('start_location')->unsigned();
            $table->integer('end_location')->unsigned();
            $table->integer('added_by')->unsigned();

            $table->foreign('vehicle_driver_id')->references('id')->on('vehicle_drivers');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->foreign('route_id')->references('id')->on('routes');
            $table->foreign('start_location')->references('id')->on('locations');
            $table->foreign('end_location')->references('id')->on('locations');
            $table->foreign('added_by')->references('id')->on('users');
            $table->timestamps();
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
        Schema::dropIfExists('trips');
    }
}
