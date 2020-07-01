<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenancePeriodicsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_periodics', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('maintenance_machine_id')->unsigned()->nullable();
            $table->text('maintenance_plan')->nullable();
            $table->integer('added_by')->unsigned()->nullable();
            $table->timestamp('date');
            $table->foreign('added_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('maintenance_machine_id')->references('id')->on('maintenance_machines')->onDelete('set null');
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('maintenance_periodics');
        Schema::enableForeignKeyConstraints();
    }
}
