<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStoreItemEntryQuantityLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_item_entry_quantity_logs', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('log_entry_id')->unsigned()->nullable();

            $table->integer('quantity_id')->unsigned();

            $table->integer('store_item_id')->unsigned();
            $table->integer('store_item_entry_id')->unsigned()->nullable();
            $table->integer('vehicle_id')->unsigned()->nullable();
            $table->decimal('entry_quantity', 19, 4);
            $table->decimal('available_quantity', 19, 4);
            $table->decimal('entry_unit_price', 19, 4);
            $table->decimal('avg_unit_price', 19, 4);
            $table->integer('parent_quantity_id')->unsigned()->nullable();
            $table->integer('added_by')->unsigned();

            $table->foreign('store_item_id')->references('id')->on('store_items');
            $table->foreign('log_entry_id')->references('id')->on('store_item_entries');
            $table->foreign('store_item_entry_id')->references('id')->on('store_item_entries');
            $table->foreign('quantity_id')->references('id')->on('store_item_quantities');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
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
        Schema::dropIfExists('store_item_entry_quantity_logs');
    }
}
