<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceServiceTaxesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_service_taxes', function (Blueprint $table) {
            $table->increments('id');
            $table->bigInteger('tax_id')->unsigned()->nullable();
            $table->foreign('tax_id')->references('id')->on('taxes'); //taxes foreign key
            $table->integer('service_id')->unsigned()->nullable();
            $table->foreign('service_id')->references('id')->on('maintenance_service_invoices'); //entries foreign key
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('maintenance_service_taxes');
        Schema::enableForeignKeyConstraints();
    }
}
