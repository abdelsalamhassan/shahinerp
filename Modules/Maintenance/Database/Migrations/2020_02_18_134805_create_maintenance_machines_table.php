<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceMachinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_machines', function (Blueprint $table) {
            $table->increments('id');
            $table->string('machine_name_ar');
            $table->string('machine_name_en');
            $table->string('machine_photo')->nullable();
            $table->string('machine_description');
            $table->integer('maintenance_work_location_id')->unsigned()->nullable();
            $table->foreign('maintenance_work_location_id')->references('id')->on('maintenance_work_locations')->onDelete('set null');
            $table->integer('manufacturer_id')->unsigned()->nullable();
            $table->foreign('manufacturer_id')->references('id')->on('machine_manufacturers')->onDelete('set null');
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('maintenance_machines');
        Schema::disableForeignKeyConstraints();
    }
}
