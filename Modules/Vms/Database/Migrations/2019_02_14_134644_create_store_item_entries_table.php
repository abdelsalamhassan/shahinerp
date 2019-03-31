<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStoreItemEntriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_item_entries', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('store_item_id')->unsigned();
            $table->integer('vehicle_id')->unsigned()->nullable();
            $table->integer('quantity');
            $table->decimal('unit_price',12,2);
            $table->decimal('total_price',12,2);
            $table->integer('added_by')->unsigned();

            $table->foreign('store_item_id')->references('id')->on('store_items');
            $table->foreign('added_by')->references('id')->on('users');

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
        Schema::dropIfExists('store_item_entries');
    }
}
