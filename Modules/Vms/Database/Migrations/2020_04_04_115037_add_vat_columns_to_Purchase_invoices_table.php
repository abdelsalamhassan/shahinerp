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



            $table->integer('saved_by')->unsigned()->nullable()->default(null)->after('is_saved');


            $table->boolean('is_accounting_approved')->nullable()->default(null)->after('saved_at');
            $table->integer('accounting_approved_by')->unsigned()->nullable()->default(null)->after('is_accounting_approved');
            $table->timestamp('accounting_approved_at')->nullable()->default(null)->after('accounting_approved_by');

            $table->boolean('is_finance_approved')->nullable()->default(null)->after('accounting_approved_at');
            $table->integer('finance_approved_by')->unsigned()->nullable()->default(null)->after('is_finance_approved');
            $table->timestamp('finance_approved_at')->nullable()->default(null)->after('finance_approved_by');

            $table->foreign('saved_by')->references('id')->on('users');
            $table->foreign('accounting_approved_by')->references('id')->on('users');
            $table->foreign('finance_approved_by')->references('id')->on('users');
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
