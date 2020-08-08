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
            $table->string('item_description');
            $table->string('item_image')->nullable();
            $table->string('alpha_code')->nullable();

            $table->integer('maintenance_machine_id')->unsigned()->nullable();
            $table->foreign('maintenance_machine_id')->references('id')->on('maintenance_machines')->onDelete('set null'); //machines foreign key

            $table->integer('maintenance_shelve_id')->unsigned()->nullable();
            $table->foreign('maintenance_shelve_id')->references('id')->on('maintenance_shelves')->onDelete('set null'); //shelve foreign key

            $table->integer('maintenance_storage_id')->unsigned()->nullable();
            $table->foreign('maintenance_storage_id')->references('id')->on('maintenance_storages')->onDelete('set null'); //shelve foreign key

            $table->integer('maintenance_type_id')->unsigned()->nullable();
            $table->foreign('maintenance_type_id')->references('id')->on('maintenance_types')->onDelete('set null'); //type foreign key

            $table->integer('item_primary_unit_id')->unsigned()->nullable();;
            $table->foreign('item_primary_unit_id')->references('id')->on('maintenance_units');

            $table->integer('item_secondary_unit_id')->unsigned()->nullable();
            $table->foreign('item_secondary_unit_id')->references('id')->on('maintenance_units');

            $table->integer('added_by')->unsigned()->nullable();
            $table->foreign('added_by')->references('id')->on('users')->onDelete('set null'); //users foreign key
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
        Schema::dropIfExists('maintenance_items');
        Schema::disableForeignKeyConstraints();
    }
}
