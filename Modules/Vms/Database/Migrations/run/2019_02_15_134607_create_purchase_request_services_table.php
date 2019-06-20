<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePurchaseRequestServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_request_services', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('request_id')->unsigned();
            $table->string('service_description');
            $table->integer('unit_id')->unsigned();
            $table->integer('quantity');
            $table->integer('vehicle_id')->unsigned()->nullable()->default(null);
            $table->text('service_notes')->nullable()->default(null);
            $table->integer('added_by')->unsigned();

            $table->foreign('request_id')->references('id')->on('purchase_requests');
            $table->foreign('unit_id')->references('id')->on('store_item_units');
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
        Schema::dropIfExists('purchase_request_services');
    }
}
