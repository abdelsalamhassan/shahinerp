<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTripItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trip_items', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('trip_id')->unsigned();
            $table->integer('start_location')->unsigned();
            $table->integer('end_location')->unsigned();
            $table->decimal('total_distance');
            $table->decimal('cargo_weight')->comment('weight for project');
            $table->integer('project_id')->unsigned();
            $table->integer('route_id')->unsigned();
            
            $table->foreign('trip_id')->references('id')->on('trips');
            $table->foreign('start_location')->references('id')->on('locations');
            $table->foreign('end_location')->references('id')->on('locations');
            $table->foreign('route_id')->references('id')->on('routes');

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
        Schema::dropIfExists('trip_items');
    }
}
