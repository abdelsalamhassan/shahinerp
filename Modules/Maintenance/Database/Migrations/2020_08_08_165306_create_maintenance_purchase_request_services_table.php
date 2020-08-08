<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenancePurchaseRequestServicesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('maintenance_purchase_request_services', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('request_id')->unsigned();
            $table->integer('type_id')->nullable();
            $table->enum('type', ['maintenanceRequest', 'maintenancejobOrder'])->nullable();
            $table->text('service_description');
            $table->integer('quantity');
            $table->integer('unit_id')->unsigned();
            $table->text('service_notes')->nullable();
            $table->integer('added_by')->unsigned();
            $table->foreign('request_id')->references('id')->on('maintenance_purchase_requests');
            $table->foreign('unit_id')->references('id')->on('maintenance_units');
            $table->foreign('added_by')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('maintenance_purchase_request_services');
        Schema::enableForeignKeyConstraints();
    }
}
