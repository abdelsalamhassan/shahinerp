<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Address', function (Blueprint $table) {
            $table->increments('AddressID');
            $table->integer('AddressSourceTypeID')->default(1);
            $table->integer('SourceKey')->default(0);
            $table->string('Name')->nullable()->default(null);
            $table->string('Line1')->nullable()->default(null);
            $table->string('Line2')->nullable()->default(null);
            $table->string('Line3')->nullable()->default(null);
            $table->string('Line4')->nullable()->default(null);
            $table->string('Postcode')->nullable()->default(null);
            $table->string('Contact')->nullable()->default(null);
            $table->string('Telephone')->nullable()->default(null);
            $table->string('Fax')->nullable()->default(null);
            $table->string('Mobile')->nullable()->default(null);
            $table->string('Email')->nullable()->default(null);
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->string('CreatedBy')->nullable()->default(null);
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
        Schema::dropIfExists('Address');
        Schema::enableForeignKeyConstraints();
    }
}
