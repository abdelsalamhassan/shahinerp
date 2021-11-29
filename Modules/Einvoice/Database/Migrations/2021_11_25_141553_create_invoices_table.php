<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->increments('id');
            $table->uuid('unique_id');
            $table->integer('serial_number');
            $table->string('alpha_serial_number')->nullable()->default(null);
            $table->date('issue_date');
            $table->date('supply_date');
            $table->boolean('is_simplified');
            $table->integer('company_id')->unsigned();
            $table->string('company_name_ar');
            $table->string('company_name_en');
            $table->integer('customer_id')->unsigned();
            $table->string('customer_name_ar');
            $table->string('customer_name_en');
            $table->string('customer_vat_number');
            $table->integer('salesman_id')->unsigned()->nullable()->default(null);
            $table->decimal('total_amount',15,4);
            $table->decimal('total_discount',15,4);
            $table->decimal('total_amount_no_vat',15,4);
            $table->integer('amount_currency_id')->unsigned();
            $table->decimal('vat_percentage',15,4);
            $table->decimal('vat_amount',15,4);
            $table->integer('vat_currency_id')->unsigned();
            $table->decimal('currency_rate',15,4);
            $table->decimal('total_amount_with_vat',15,4);
            $table->string('amount_in_wrods');
            $table->text('notes')->nullable()->default(null);
            $table->string('qr_code_path');
            $table->string('xml_path');
            $table->string('e_invoice_path');
            $table->integer('created_by')->unsigned();
            $table->integer('saved_by')->unsigned()->nullable()->default(null);
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->softDeletes();
            $table->timestamps();
            $table->dateTime('saved_at')->nullable()->default(null);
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
        Schema::dropIfExists('invoices');
        Schema::enableForeignKeyConstraints();
    }
}
