<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNoticesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notices', function (Blueprint $table) {
            $table->increments('id');
            $table->uuid('unique_id')->unique();
            $table->integer('serial_number');
            $table->integer('invoice_id')->unsigned()->nullable()->default(null);
            $table->integer('notice_type_id')->unsigned();
            $table->integer('credit_type_id')->unsigned();
            $table->boolean('is_credit')->comment('True Decreases and False Increases Invoice Amount');
            $table->date('issue_date');
            $table->text('issue_reason')->nullable()->default(null);
            $table->date('supply_date')->comment('Actual date for delivery in invoice');
            $table->boolean('is_simplified');
            $table->string('alpha_serial_number')->nullable()->default(null);
            $table->decimal('total_amount',15,4)->default(0);
            $table->decimal('total_discount',15,4)->default(0);
            $table->decimal('discount_percentage',15,4)->default(0);
            $table->decimal('total_amount_no_vat',15,4)->default(0);
            $table->integer('amount_currency_id')->unsigned()->nullable()->default(null);
            $table->decimal('vat_percentage',15,4)->default(0);
            $table->decimal('vat_amount',15,4)->default(0);
            $table->integer('vat_currency_id')->unsigned()->nullable()->default(null);
            $table->decimal('currency_rate',15,4)->default(0);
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
            $table->softDeletes();
            $table->dateTime('saved_at')->nullable()->default(null);


            $table->foreign('invoice_id')->references('id')->on('invoices');
            $table->foreign('amount_currency_id')->references('id')->on('currencies');
            $table->foreign('vat_currency_id')->references('id')->on('currencies');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('saved_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->foreign('notice_type_id')->references('id')->on('notice_types');
            $table->foreign('credit_type_id')->references('id')->on('credit_types');
            $table->foreign('payment_type_id')->references('id')->on('payment_types');
            $table->foreign('payment_term_id')->references('id')->on('payment_terms');
            $table->foreign('company_bank_account_id')->references('id')->on('bank_accounts');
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
        Schema::dropIfExists('notices');
        Schema::enableForeignKeyConstraints();
    }
}
