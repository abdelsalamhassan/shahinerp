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
            $table->decimal('unit_price_without_vat',12,2)->after('quantity');
            $table->decimal('vat_percentage',12,2)->after('unit_price_without_vat');
            $table->decimal('unit_price_vat_amount',12,2)->after('vat_percentage');
            $table->decimal('total_price_without_vat',12,2)->after('unit_price');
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
        });
    }
}
