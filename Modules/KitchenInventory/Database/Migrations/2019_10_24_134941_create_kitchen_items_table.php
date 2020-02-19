<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKitchenItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kitchen_items', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('item_primary_unit_id')->unsigned();
            $table->integer('item_secondary_unit_id')->unsigned()->nullable()->default(null);
            $table->string('item_description_ar')->unique();
            $table->string('item_description_en')->unique();
            $table->integer('minimum_quantity')->unsigned()->nullable()->default(null);
            $table->integer('maximum_quantity')->unsigned()->nullable()->default(null);
            $table->integer('added_by')->unsigned();


            $table->foreign('item_primary_unit_id')->references('id')->on('kitchen_item_units');
            $table->foreign('item_secondary_unit_id')->references('id')->on('kitchen_item_units');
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('kitchen_items');
        Schema::enableForeignKeyConstraints();
    }
}
