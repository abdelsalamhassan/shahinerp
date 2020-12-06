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
        Schema::create('Customer', function (Blueprint $table) {
            $table->increments('CustomerID');
            $table->string('Name')/*->unique()*/;
            $table->integer('CustomerTypeID')->nullable()->default(null);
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
            $table->integer('CurrencyID')->default(1)->unsigned();
            $table->integer('TaxCodeID')->nullable()->default(null)->unsigned();
            $table->integer('PaymentTermsID')->nullable()->default(null)->unsigned();
            $table->integer('EDIFileFormat')->nullable()->default(null);
            $table->string('EDIReference')->nullable()->default(null);
            $table->string('EDIEMail')->nullable()->default(null);
            $table->string('EDISubjectHeaderSuffix')->nullable()->default(null);
            $table->softDeletes();

            $table->foreign('CurrencyID')->references('CurrencyID')->on('Currency');
            $table->foreign('PaymentTermsID')->references('PaymentTermsID')->on('PaymentTerms');
            $table->foreign('TaxCodeID')->references('TaxCodeID')->on('TaxCode');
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
        Schema::dropIfExists('Customer');
        Schema::enableForeignKeyConstraints();
    }
}
