<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVehicleTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicle_types', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('vehicle_classification_id')->unsigned();
            $table->string('vehicle_type_ar')->unique();
            $table->string('vehicle_type_en')->unique();
            $table->string('vehicle_profile_pic')->nullable()->default(null);
            $table->integer('added_by')->unsigned();
            
            $table->foreign('added_by')->references('id')->on('users');
            $table->foreign('vehicle_classification_id')->references('id')->on('vehicle_classifications');
            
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
        Schema::dropIfExists('vehicle_types');
    }
}