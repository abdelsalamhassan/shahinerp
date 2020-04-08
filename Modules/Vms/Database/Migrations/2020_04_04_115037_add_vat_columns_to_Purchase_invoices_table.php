<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddVatColumnsToPurchaseInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_invoices', function (Blueprint $table) {

            $table->decimal('total_amount_without_vat',12,2)->after('supplier_id');
            $table->decimal('vat_percentage',12,2)->after('total_amount_without_vat');
            $table->decimal('vat_amount',12,2)->after('vat_percentage');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_invoices', function (Blueprint $table) {
            $table->dropColumn('total_amount_without_vat');
            $table->dropColumn('vat_percentage');
            $table->dropColumn('vat_amount');
        });
    }
}
