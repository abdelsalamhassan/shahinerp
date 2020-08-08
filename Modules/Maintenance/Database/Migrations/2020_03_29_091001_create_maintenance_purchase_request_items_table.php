<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenancePurchaseRequestItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_purchase_request_items', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('request_id')->unsigned();
            $table->integer('item_id')->unsigned();
            $table->text('quantity');
            $table->integer('stock_quantity');
            $table->text('item_notes')->nullable();
            $table->integer('added_by')->unsigned();
            $table->integer('type_id')->nullable();
            $table->enum('type', ['maintenanceRequest', 'maintenancejobOrder', 'stock'])->nullable();
            $table->foreign('request_id')->references('id')->on('maintenance_purchace_requests');
            $table->foreign('item_id')->references('id')->on('maintenance_items');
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
        Schema::dropIfExists('maintenance_purchase_request_items');
        Schema::enableForeignKeyConstraints();
    }
}
