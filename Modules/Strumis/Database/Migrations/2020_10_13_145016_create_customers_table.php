<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->increments('CustomerID');
            $table->string('Name');
            $table->integer('CustomerTypeID');
            $table->string('Contact')->nullable()->default(null);
            $table->string('Telephone')->nullable()->default(null);
            $table->string('Fax')->nullable()->default(null);
            $table->string('Mobile')->nullable()->default(null);
            $table->string('Email')->nullable()->default(null);
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->string('CreatedBy')->nullable()->default(null);
            $table->integer('Version')->default(1);
            $table->tinyInteger('System')->nullable()->default(0);
            $table->string('ExternalReference')->nullable()->default(null);
            $table->integer('CurrencyID')->default(1);
            $table->integer('TaxCodeID')->nullable()->default(null);
            $table->integer('PaymentTermsID')->nullable()->default(null);
            $table->integer('EDIFileFormat')->nullable()->default(null);
            $table->string('EDIReference')->nullable()->default(null);
            $table->string('EDIEMail')->nullable()->default(null);
            $table->string('EDISubjectHeaderSuffix')->nullable()->default(null);

            $table->foreign('CurrencyID')->references('CurrencyID')->on('currencies');
            $table->foreign('PaymentTermsID')->references('PaymentTermsID')->on('payment_terms');
            $table->foreign('TaxCodeID')->references('TaxCodeID')->on('tax_codes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customers');
    }
}
