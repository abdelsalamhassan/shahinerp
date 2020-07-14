<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceUserMachinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_user_machines', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('added_by')->unsigned()->nullable();
            $table->foreign('added_by')->references('id')->on('users')->onDelete('set null'); //users foreign key

            $table->integer('maintenance_machine_id')->unsigned()->nullable();
            $table->foreign('maintenance_machine_id')->references('id')->on('maintenance_machines')->onDelete('set null'); //machines foreign key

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
        Schema::dropIfExists('maintenance_user_machines');
        Schema::enableForeignKeyConstraints();
    }
}
