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
            $table->uuid('unique_id')->unique();
            $table->integer('serial_number');
            $table->integer('company_id')->unsigned();
            $table->integer('company_address_id')->unsigned()->nullable()->default(null);
            $table->integer('company_identifier_id')->unsigned()->nullable()->default(null);
            $table->integer('customer_id')->unsigned();
            $table->integer('invoice_type_id')->unsigned()->nullable()->default(null);
            $table->integer('customer_address_id')->unsigned()->nullable()->default(null);
            $table->integer('customer_identifier_id')->unsigned()->nullable()->default(null);
//            $table->integer('issue_type_id')->unsigned()->nullable()->default(null);
//            $table->integer('transaction_type_id')->unsigned()->nullable()->default(null);
            $table->integer('salesman_id')->unsigned()->nullable()->default(null);
            $table->integer('salesman2_id')->unsigned()->nullable()->default(null);
            $table->string('po_number')->nullable()->default(null)->comment('Purchase Order Number');
            $table->string('fabrication_number')->nullable()->default(null)->comment('Fabrication Order Number or Contract Number');
            $table->string('alpha_serial_number')->nullable()->default(null);
            $table->date('issue_date');
            $table->date('supply_date')->comment('Actual date for delivery');
            $table->boolean('is_simplified');
            $table->decimal('total_amount',15,4)->default(0);
            $table->decimal('total_discount',15,4)->default(0);
            $table->decimal('discount_percentage',15,4)->default(0);
            $table->decimal('total_amount_no_vat',15,4)->default(0);
            $table->integer('amount_currency_id')->unsigned()->nullable()->default(null);
            $table->decimal('vat_percentage',15,4)->default(0);
            $table->decimal('vat_amount',15,4)->default(0);
            $table->integer('vat_currency_id')->unsigned()->nullable()->default(null);
            $table->decimal('currency_rate',15,4)->default(1);
            $table->decimal('total_amount_with_vat',15,4)->default(0);
            $table->string('tax_code')->default('VAT');
            $table->string('amount_in_words')->default('');
            $table->text('notes')->nullable()->default(null);
            $table->string('qr_data')->nullable()->default(null);
            $table->string('pdf_path')->nullable()->default(null);
            $table->string('xml_path')->nullable()->default(null);
            $table->string('e_invoice_path')->nullable()->default(null);
            $table->string('hash')->nullable()->default(null);
            $table->integer('payment_type_id')->unsigned()->nullable()->default(null);
            $table->integer('payment_term_id')->unsigned()->nullable()->default(null);
            $table->integer('company_bank_account_id')->unsigned()->nullable()->default(null);
            $table->string('special_transaction_desc')->nullable()->default(null);
            $table->string('crypto_stamp')->nullable()->default(null);
            $table->integer('created_by')->unsigned();
            $table->integer('saved_by')->unsigned()->nullable()->default(null);
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->timestamps();
            $table->dateTime('saved_at')->nullable()->default(null);
            $table->softDeletes();

            $table->unique(['company_id','serial_number']);
            $table->unique(['company_id','alpha_serial_number']);
            $table->foreign('company_id')->references('id')->on('companies');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreign('salesman_id')->references('id')->on('salesmen');
            $table->foreign('amount_currency_id')->references('id')->on('currencies');
            $table->foreign('vat_currency_id')->references('id')->on('currencies');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('saved_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->foreign('company_address_id')->references('id')->on('addresses');
            $table->foreign('customer_address_id')->references('id')->on('addresses');
            $table->foreign('invoice_type_id')->references('id')->on('invoice_types');
//            $table->foreign('issue_type_id')->references('id')->on('issue_types');
//            $table->foreign('transaction_type_id')->references('id')->on('transaction_types');
            $table->foreign('payment_type_id')->references('id')->on('payment_types');
            $table->foreign('payment_term_id')->references('id')->on('payment_terms');
            $table->foreign('company_bank_account_id')->references('id')->on('bank_accounts');
            $table->foreign('company_identifier_id')->references('id')->on('identifiers');
            $table->foreign('customer_identifier_id')->references('id')->on('identifiers');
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
