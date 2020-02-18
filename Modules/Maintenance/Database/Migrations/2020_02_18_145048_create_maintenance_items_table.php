<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_items', function (Blueprint $table) {
            $table->increments('id');


                $table->string('item_name_ar');
                $table->string('item_name_en');
                $table->string('description');
                $table->string('image');

                $table->integer('added_by')->unsigned();
                $table->foreign('added_by')->references('id')->on('users');//users foreign key

                $table->integer('maintenance_unit_id')->unsigned();
                $table->foreign('maintenance_unit_id')->references('id')->on('maintenance_units');//units foreign key

                $table->integer('maintenance_machine_id')->unsigned();
                $table->foreign('maintenance_machine_id')->references('id')->on('maintenance_machines');//machines foreign key

                $table->integer('maintenance_shelve_id')->unsigned();
                $table->foreign('maintenance_shelve_id')->references('id')->on('maintenance_shelves');//shelve foreign key

                $table->integer('maintenance_type_id')->unsigned();
                $table->foreign('maintenance_type_id')->references('id')->on('maintenance_types');//type foreign key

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
        Schema::dropIfExists('maintenance_items');
    }
}
