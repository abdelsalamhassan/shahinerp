<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePurchaseRequestItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_request_items', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('request_id')->unsigned();
            $table->integer('store_item_id')->unsigned();
            $table->integer('vehicle_id')->unsigned()->nullable()->default(null);
            $table->decimal('quantity',12,2);
            $table->decimal('stock_quantity',12,2);
            $table->text('item_notes')->nullable()->default(null);
            $table->integer('added_by')->unsigned();

            $table->foreign('request_id')->references('id')->on('purchase_requests');
            $table->foreign('store_item_id')->references('id')->on('store_items');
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
        Schema::dropIfExists('purchase_request_items');
    }
}
