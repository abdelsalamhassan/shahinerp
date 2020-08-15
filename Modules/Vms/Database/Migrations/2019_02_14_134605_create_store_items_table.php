<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStoreItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_items', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('item_type_id')->unsigned();
            $table->integer('item_trademark_id')->unsigned();
            $table->string('item_specifications');
            $table->integer('item_unit_id')->unsigned();
            $table->integer('maximum_quantity')->unsigned()->nullable()->default(null);
            $table->decimal('avg_unit_price', 12, 2)->default(0);
            $table->integer('added_by')->unsigned();

            $table->foreign('item_type_id')->references('id')->on('store_item_types');
            $table->foreign('item_trademark_id')->references('id')->on('store_item_trademarks');
            $table->foreign('item_unit_id')->references('id')->on('store_item_units');
            $table->foreign('added_by')->references('id')->on('users');
            $table->unique(['item_type_id', 'item_trademark_id', 'item_specifications'], 'store_item_unique_description');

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
        Schema::dropIfExists('store_items');
        Schema::enableForeignKeyConstraints();
    }
}
