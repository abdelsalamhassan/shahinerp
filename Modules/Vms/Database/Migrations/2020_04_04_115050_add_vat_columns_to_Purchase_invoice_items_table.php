<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddVatColumnsToPurchaseInvoiceItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_invoice_items', function (Blueprint $table) {

            $table->integer('purchase_requester_id')->unsigned()->nullable()->after('store_item_id');
            $table->integer('purchase_request_id')->unsigned()->nullable()->after('purchase_requester_id');
            $table->integer('vehicle_id')->unsigned()->nullable()->after('purchase_request_id');

            $table->decimal('unit_price_without_vat',19,4)->after('quantity');
            $table->decimal('vat_percentage',19,4)->after('unit_price_without_vat');
            $table->decimal('unit_price_vat_amount',19,4)->after('vat_percentage');
            $table->decimal('total_price_without_vat',19,4)->after('unit_price');



            $table->foreign('purchase_requester_id')->references('id')->on('store_purchase_requesters');
            $table->foreign('purchase_request_id')->references('id')->on('purchase_requests');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');

        });


//            $table->boolean('is_opening_balance')->default(false)->after('item_notes');
        /*Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('store_item_entry_quantity_logs');
        Schema::enableForeignKeyConstraints();*/
        /*Schema::dropIfExists('store_item_entries');
        Schema::table('store_item_quantities', function (Blueprint $table) {
            $table->dropForeign(['store_item_entry_id']);
//            $table->renameColumn('store_item_entry_id', 'invoice_item_id');
            $table->foreign('store_item_entry_id')->references('id')->on('store_item_entries');
        });*/
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_invoice_items', function (Blueprint $table) {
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
