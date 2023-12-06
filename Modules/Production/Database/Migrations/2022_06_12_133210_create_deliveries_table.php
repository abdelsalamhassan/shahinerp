<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDeliveriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('delivery_date');
            $table->integer('job_id')->unsigned();
            $table->integer('vehicle_id')->unsigned()->nullable();
            $table->integer('driver_id')->unsigned()->nullable();
            $table->string('delivery_note_number');
            $table->string('delivery_note_file');
            $table->dateTime('departure_date');
            $table->dateTime('arrival_date');
            $table->integer('departure_km')->nullable();
            $table->integer('arrival_km');
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->integer('saved_by')->unsigned()->nullable()->default(null);
            $table->dateTime('saved_at')->nullable()->default(null);
            $table->text('notes')->nullable()->default(null);
            $table->double('weight_noload', 15, 4)->default(0);
            $table->double('weight_onload', 15, 4)->default(0);
            $table->double('expected_weight', 15, 4)->default(0);
            // These two columns are used when delivery is by the customer's car.
            $table->text('vehicle_name')->nullable()->default(null);
            $table->text('driver_name')->nullable()->default(null);

            $table->timestamps();
            $table->softDeletes();


            $table->foreign('job_id')->references('id')->on('jobs');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->foreign('saved_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('deliveries');
        Schema::enableForeignKeyConstraints();
    }
}
