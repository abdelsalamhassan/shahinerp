<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvoiceItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('invoice_id')->unsigned();
            $table->integer('service_id')->unsigned();

            $table->decimal('quantity',15,4);
            $table->decimal('unit_price',15,4);
            $table->decimal('total_amount',15,4);
            $table->decimal('total_discount',15,4);
            $table->decimal('total_amount_no_vat',15,4);
            $table->decimal('vat_percentage',15,4);
            $table->decimal('vat_amount',15,4);
            $table->decimal('total_amount_with_vat',15,4);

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
        Schema::dropIfExists('invoice_items');
    }
}
