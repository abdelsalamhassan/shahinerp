<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTrafficViolationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('traffic_violations', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('violation_type_id')->unsigned();
            $table->string('violation_number')->unique();
            $table->date('violation_date');
//            $table->time('violation_time');
            $table->integer('vehicle_id')->unsigned();
            $table->integer('driver_id')->unsigned();
            $table->decimal('violation_value',12,2);
            $table->text('violation_notes')->nullable()->default(null);
            $table->boolean('is_paid')->default(false);
            $table->integer('added_by')->unsigned();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('violation_type_id')->references('id')->on('traffic_violation_types');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->foreign('driver_id')->references('id')->on('vehicle_drivers');
            $table->foreign('added_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('traffic_violations');
    }
}
