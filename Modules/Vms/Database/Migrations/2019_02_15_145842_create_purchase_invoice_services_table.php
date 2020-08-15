<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePurchaseInvoiceServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_invoice_services', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('invoice_id')->unsigned();
            $table->string('service_description');
            $table->integer('unit_id')->unsigned();
            $table->integer('quantity');
            $table->decimal('unit_price', 19, 4);
            $table->decimal('total_price', 19, 4);
            $table->text('service_notes')->nullable()->default(null);
            $table->integer('added_by')->unsigned();

            $table->foreign('invoice_id')->references('id')->on('purchase_invoices');
            $table->foreign('unit_id')->references('id')->on('store_item_units');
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
        Schema::dropIfExists('purchase_invoice_services');
    }
}
