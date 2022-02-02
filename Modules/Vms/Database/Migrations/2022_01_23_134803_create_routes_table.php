<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRoutesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('routes', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('start_location')->unsigned();
            $table->integer('end_location')->unsigned();
            $table->decimal('going_distance');
            $table->decimal('incoming_distance');
            $table->decimal('total_distance');
            $table->decimal('price_for_liter');
            $table->boolean('is_diesel')->default(true);
            $table->decimal('consumption_rate');
            $table->decimal('total_liter');
            $table->decimal('extra_cost_value');
            $table->decimal('extra_cost')->comment('add 10% for total trip');
            $table->decimal('rounding_value')->comment('round to closer 5');
            $table->decimal('total_cost')->comment(' (total_distance/consumption_rate)*price_for_liter + extra_cost(10%) + rounding_value');
            $table->decimal('normal_trip_cost')->comment('for 16-20 ton');
            $table->decimal('extra_trip_cost')->nullable()->comment('for 16 <= wight <= 20');
            $table->integer('added_by')->unsigned();

            $table->foreign('added_by')->references('id')->on('users');
            $table->foreign('start_location')->references('id')->on('locations');
            $table->foreign('end_location')->references('id')->on('locations');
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
        Schema::dropIfExists('routes');
    }
}
