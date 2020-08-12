<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVehicleMaintenanceServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicle_maintenance_services', function (Blueprint $table) {
            $table->increments('id');
//            $table->integer('purchase_requester_id')->unsigned()->nullable();
            $table->integer('purchase_request_id')->unsigned()->nullable();
//            $table->integer('purchase_invoice_id')->unsigned();
            $table->integer('invoice_service_id')->unsigned();
            $table->integer('vehicle_id')->unsigned()->nullable();
            $table->integer('quantity');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('total_price', 12, 2);
            $table->text('service_attachment')->nullable()->default(null);
            $table->text('service_notes')->nullable()->default(null);
            $table->integer('added_by')->unsigned();

//            $table->foreign('purchase_requester_id')->references('id')->on('store_purchase_requesters');
            $table->foreign('purchase_request_id')->references('id')->on('purchase_requests');
//            $table->foreign('purchase_invoice_id')->references('id')->on('purchase_invoices');
            $table->foreign('invoice_service_id')->references('id')->on('purchase_invoice_services');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->foreign('added_by')->references('id')->on('users');

            $table->timestamps();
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
        Schema::dropIfExists('vehicle_maintenance_services');
    }
}
