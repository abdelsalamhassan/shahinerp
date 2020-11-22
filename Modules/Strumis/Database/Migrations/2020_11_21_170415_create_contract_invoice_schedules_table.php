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
        Schema::create('contract_invoice_schedules', function (Blueprint $table) {
            $table->increments('ContractInvoiceScheduleID');

            $table->integer('ContractID');
            $table->string('Name')->nullable()->default(null);
            $table->dateTime('ExpectedInvoiceDate');
            $table->float('ExpectedInvoiceValue');
            $table->integer('CostCodeID');
            $table->float('ActualInvoiceValue');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contract_invoice_schedules');
    }
}
