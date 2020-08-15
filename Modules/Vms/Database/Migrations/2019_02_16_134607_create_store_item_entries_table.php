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
            $table->integer('purchase_requester_id')->unsigned()->nullable();
            $table->integer('purchase_request_id')->unsigned()->nullable();
            $table->integer('purchase_invoice_id')->unsigned()->nullable();
//            $table->integer('supplier_id')->unsigned()->nullable();
            $table->integer('vehicle_id')->unsigned()->nullable();
            $table->decimal('quantity', 19, 4);
            $table->decimal('unit_price', 19, 4);
            $table->decimal('total_price', 19, 4);
            $table->text('entry_attachment')->nullable()->default(null);
            $table->text('entry_notes')->nullable()->default(null);
            $table->boolean('is_opening_balance')->default(false);
            $table->integer('added_by')->unsigned();

            $table->foreign('store_item_id')->references('id')->on('store_items');
            $table->foreign('purchase_requester_id')->references('id')->on('store_purchase_requesters');
            $table->foreign('purchase_request_id')->references('id')->on('purchase_requests');
            $table->foreign('purchase_invoice_id')->references('id')->on('purchase_invoices');
//            $table->foreign('supplier_id')->references('id')->on('store_suppliers');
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('store_item_entries');
        Schema::enableForeignKeyConstraints();
    }
}
