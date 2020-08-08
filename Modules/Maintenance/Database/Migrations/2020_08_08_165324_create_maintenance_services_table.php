<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceServicesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('maintenance_services', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('requester_id')->unsigned()->nullable();
            $table->integer('request_id')->unsigned()->nullable();
            $table->integer('invoice_id')->unsigned();
            $table->integer('pr_service_id')->unsigned();

            $table->text('service_attachment')->nullable();
            $table->text('service_notes')->nullable();
            $table->integer('added_by')->unsigned();
            $table->integer('quantity');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('total_price', 12, 2);
            $table->decimal('price_without_vat', 19, 4)->default(0.00);
            $table->decimal('vat_percentage', 19, 4)->default(0.00);
            $table->decimal('vat_amount', 19, 4)->default(0.00);
            $table->decimal('price_before_discount', 19, 4)->default(0.00);
            $table->decimal('price_discount', 19, 4)->default(0.00);

            $table->foreign('requester_id')->references('id')->on('store_purchase_requesters');
            $table->foreign('request_id')->references('id')->on('maintenance_purchase_requests');
            $table->foreign('invoice_id')->references('id')->on('maintenance_invoices');
            $table->foreign('pr_service_id')->references('id')->on('maintenance_purchase_request_services');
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
        Schema::dropIfExists('maintenance_services');
        Schema::enableForeignKeyConstraints();
    }
}
