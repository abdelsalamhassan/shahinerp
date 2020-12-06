<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateContractInvoiceSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ContractInvoiceSchedule', function (Blueprint $table) {
            $table->increments('ContractInvoiceScheduleID');
            $table->integer('ContractID')->default(0)->unsigned();
            $table->string('Name')->nullable()->default(null);
            $table->dateTime('ExpectedInvoiceDate');
            $table->float('ExpectedInvoiceValue',13,2)->default(0);
            $table->integer('CostCodeID')->default(1);
            $table->float('ActualInvoiceValue',13,2)->default(0);
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->string('CreatedBy')->nullable()->default(null);
            $table->softDeletes();
            $table->foreign('ContractID')->references('ContractID')->on('Contract');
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
        Schema::dropIfExists('ContractInvoiceSchedule');
        Schema::enableForeignKeyConstraints();
    }
}
