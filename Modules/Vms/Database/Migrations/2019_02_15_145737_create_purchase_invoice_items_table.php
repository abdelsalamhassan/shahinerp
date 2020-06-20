<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePurchaseInvoiceItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_invoice_items', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('invoice_id')->unsigned();
            $table->integer('store_item_id')->unsigned();
            $table->decimal( 'quantity', 19, 4);
            $table->decimal('unit_price',19,4);
            $table->decimal('total_price',19,4);
            $table->text('item_notes')->nullable()->default(null);
            $table->integer('added_by')->unsigned();

            $table->foreign('invoice_id')->references('id')->on('purchase_invoices');
            $table->foreign('store_item_id')->references('id')->on('store_items');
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
        Schema::dropIfExists('purchase_invoice_items');
    }
}
