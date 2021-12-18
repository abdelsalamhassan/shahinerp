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
            $table->integer('billable_id')->unsigned();
            $table->integer('billable_type')->unsigned();
//            $table->integer('service_id')->unsigned();
            $table->string('service_description');
            $table->decimal('quantity',15,4);
            $table->decimal('unit_price',15,4);
            $table->decimal('total_amount',15,4);
            $table->decimal('total_discount',15,4);
            $table->decimal('discount_percentage',15,4)->default(0);
            $table->decimal('total_amount_no_vat',15,4);
            $table->integer('amount_currency_id')->unsigned();
            $table->decimal('vat_percentage',15,4);
            $table->decimal('vat_amount',15,4);
            $table->integer('vat_currency_id')->unsigned();
            $table->decimal('currency_rate',15,4);
            $table->decimal('total_amount_with_vat',15,4);
            $table->string('tax_code')->default('VAT');
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('invoice_id')->references('id')->on('invoices');
            $table->foreign('service_id')->references('id')->on('services');
            $table->foreign('amount_currency_id')->references('id')->on('currencies');
            $table->foreign('vat_currency_id')->references('id')->on('currencies');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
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
        Schema::dropIfExists('invoice_items');
        Schema::enableForeignKeyConstraints();
    }
}
