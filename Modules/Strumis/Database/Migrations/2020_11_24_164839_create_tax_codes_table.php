<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTaxCodesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('TaxCode', function (Blueprint $table) {
            $table->increments('TaxCodeID');
            $table->string('Name')->nullable()->default(null);
            $table->string('Description')->nullable()->default(null);
            $table->float('TaxPercentage',13,2)->nullable()->default(0);
            $table->string('CreatedBy')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->integer('Version')->default(1);
            $table->string('ExternalReference')->nullable()->default(null);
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
        Schema::dropIfExists('TaxCode');
        Schema::enableForeignKeyConstraints();
    }
}
