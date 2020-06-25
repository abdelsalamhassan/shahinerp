<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDiscountColumnsToPurchaseInvoiceServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_invoice_services', function (Blueprint $table) {
            $table->decimal('unit_price_before_discount',19,4)->after('quantity')->default(0.00);
            $table->decimal('unit_price_discount',19,4)->after('unit_price_before_discount')->default(0.00);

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
            $table->dropColumn('unit_price_before_discount');
            $table->dropColumn('unit_price_discount');

        });
    }
}
