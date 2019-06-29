<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVehicleKeysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicle_keys', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('vehicle_id')->unsigned();
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->integer('key_type_id')->unsigned();
            $table->foreign('key_type_id')->references('id')->on('vehicle_key_types');
            $table->integer('quantity')->default(1);
            $table->integer('received_by')->unsigned()->nullable();
            $table->foreign('received_by')->references('id')->on('vehicle_drivers');
            $table->string('notes')->nullable()->default(null);
            $table->integer('added_by')->unsigned();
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
        Schema::dropIfExists('vehicle_keys');
    }
}
