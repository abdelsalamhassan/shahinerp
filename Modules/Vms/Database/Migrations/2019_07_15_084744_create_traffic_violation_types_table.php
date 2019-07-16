<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTrafficViolationTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('traffic_violation_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('violation_type_name_ar');
            $table->string('violation_type_name_en');
            $table->integer('added_by')->unsigned();
            $table->timestamps();
            $table->softDeletes();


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
        Schema::dropIfExists('traffic_violation_types');
    }
}
