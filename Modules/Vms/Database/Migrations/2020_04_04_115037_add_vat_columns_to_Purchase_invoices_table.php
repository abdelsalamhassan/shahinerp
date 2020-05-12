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

            $table->decimal('total_amount_without_vat',19,4)->after('supplier_id')->default(0.00);
            $table->decimal('vat_percentage',19,4)->after('total_amount_without_vat')->default(0.00);
            $table->decimal('vat_amount',19,4)->after('vat_percentage')->default(0.00);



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


            $table->dropForeign(['saved_by']);
            $table->dropForeign(['accounting_approved_by']);
            $table->dropForeign(['finance_approved_by']);

            $table->dropColumn('saved_by');
            $table->dropColumn('is_accounting_approved');
            $table->dropColumn('accounting_approved_by');
            $table->dropColumn('accounting_approved_at');
            $table->dropColumn('is_finance_approved');
            $table->dropColumn('finance_approved_by');
            $table->dropColumn('finance_approved_at');
        });
    }
}
