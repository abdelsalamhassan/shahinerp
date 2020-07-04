<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceShelvesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_shelves', function (Blueprint $table) {
            $table->increments('id');
            $table->string('shelve_name_ar');
            $table->string('shelve_name_en');
            $table->integer('maintenance_storage_id')->unsigned()->nullable();
            $table->foreign('maintenance_storage_id')->references('id')->on('maintenance_storages')->onDelete('set null');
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
        Schema::dropIfExists('maintenance_shelves');
        Schema::disableForeignKeyConstraints();
    }
}
