<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVehicleModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicle_models', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('vehicle_trademark_id')->unsigned();
            $table->string('vehicle_model_ar');
            $table->string('vehicle_model_en');
            $table->integer('added_by')->unsigned();
            
            $table->foreign('vehicle_trademark_id')->references('id')->on('vehicle_trademarks');
            $table->foreign('added_by')->references('id')->on('users');
            
            $table->unique(['vehicle_trademark_id', 'vehicle_model_ar'],'vehicle_model_unique_key_constraint');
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
        Schema::dropIfExists('vehicle_models');
    }
}