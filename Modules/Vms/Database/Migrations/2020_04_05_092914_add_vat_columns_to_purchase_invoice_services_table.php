<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddVatColumnsToPurchaseInvoiceServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_invoice_services', function (Blueprint $table) {
//            $table->renameColumn('service_description', 'service_description_ar');
//            $table->string('service_description_en');
            $table->integer('purchase_requester_id')->unsigned()->nullable()->default(null)->after('invoice_id');
            $table->integer('purchase_request_id')->unsigned()->nullable()->default(null)->after('purchase_requester_id');
            $table->integer('vehicle_id')->unsigned()->nullable()->default(null)->after('purchase_request_id');

            $table->decimal('unit_price_without_vat',19,4)->after('quantity');
            $table->decimal('vat_percentage',19,4)->after('unit_price_without_vat');
            $table->decimal('unit_price_vat_amount',19,4)->after('vat_percentage');
            $table->decimal('total_price_without_vat',19,4)->after('unit_price');

            $table->foreign('purchase_requester_id')->references('id')->on('store_purchase_requesters');
            $table->foreign('purchase_request_id')->references('id')->on('purchase_requests');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_invoice_services', function (Blueprint $table) {
            $table->dropColumn('unit_price_without_vat');
            $table->dropColumn('vat_percentage');
            $table->dropColumn('unit_price_vat_amount');
            $table->dropColumn('total_price_without_vat');


            $table->dropForeign(['purchase_requester_id']);
            $table->dropForeign(['purchase_request_id']);
            $table->dropForeign(['vehicle_id']);

            $table->dropColumn('purchase_requester_id');
            $table->dropColumn('purchase_request_id');
            $table->dropColumn('vehicle_id');
        });
    }
}
