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
                $table->integer('type_id')->nullable();
                $table->enum('type', ['maintenanceRequest', 'maintenancejobOrder','stock'])->nullable();
                $table->text('service_description')->nullable();
                $table->integer('quantity')->nullable();
                $table->text('service_notes')->nullable();

                $table->unsignedBigInteger('service_id')->unsigned()->nullable();
                $table->foreign('service_id')->references('id')->on('maintenance_services');

                $table->integer('machine_id')->unsigned()->nullable();
                $table->foreign('machine_id')->references('id')->on('maintenance_machines');

                $table->integer('request_id')->unsigned()->nullable();
                $table->foreign('request_id')->references('id')->on('maintenance_purchase_requests');

                $table->integer('unit_id')->unsigned()->nullable();
                $table->foreign('unit_id')->references('id')->on('maintenance_units');

                $table->integer('added_by')->unsigned();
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
