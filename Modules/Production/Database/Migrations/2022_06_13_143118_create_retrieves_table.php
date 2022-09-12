<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRetrievesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('retrieves', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('job_id')->unsigned();
            $table->integer('vehicle_id')->unsigned();
            $table->integer('driver_id')->unsigned();

            $table->string('retrieve_file_name');
            $table->text('file_path');
            $table->text('notes')->nullable()->default(null);


            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);

            $table->integer('return_number')->unsigned();
            $table->dateTime('return_date');
            $table->dateTime('departure_date');
            $table->dateTime('arrival_date');
            $table->integer('departure_km')->unsigned();
            $table->integer('arrival_km')->unsigned();
            $table->integer('weight_no_load')->unsigned();
            $table->integer('weight_on_load')->unsigned();
            $table->float('expected_weight')->unsigned()->default(0);
            $table->text('return_reason')->nullable();
            $table->text('vehicle_name')->nullable()->default(null);
            $table->text('driver_name')->nullable()->default(null);

            $table->dateTime('saved_at')->nullable()->default(null);
            $table->integer('saved_by')->unsigned()->nullable()->default(null);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->foreign('driver_id')->references('id')->on('vehicle_drivers');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('retrieves');
    }
}
