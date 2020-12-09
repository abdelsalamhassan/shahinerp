<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePaymentTermsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('PaymentTerms', function (Blueprint $table) {
            $table->increments('PaymentTermsID');
            $table->string('Name')->nullable()->default(null);
            $table->string('Description')->nullable()->default(null);
            $table->string('CreatedBy')->nullable()->default(null);
            $table->text('Notes')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->integer('Version')->default(1);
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
        Schema::dropIfExists('PaymentTerms');
        Schema::enableForeignKeyConstraints();
    }
}
