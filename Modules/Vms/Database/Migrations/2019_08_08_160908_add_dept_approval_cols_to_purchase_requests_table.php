<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDeptApprovalColsToPurchaseRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_requests', function (Blueprint $table) {
            $table->boolean('is_stores_approved')->nullable()->default(null)->after('saved_at');
            $table->integer('stores_approved_by')->unsigned()->nullable()->default(null)->after('is_stores_approved');
            $table->timestamp('stores_approved_at')->nullable()->default(null)->after('stores_approved_by');
            $table->boolean('is_purchases_approved')->nullable()->default(null)->after('stores_approved_at');
            $table->integer('purchases_approved_by')->unsigned()->nullable()->default(null)->after('is_purchases_approved');
            $table->timestamp('purchases_approved_at')->nullable()->default(null)->after('purchases_approved_by');
            $table->boolean('is_finance_approved')->nullable()->default(null)->after('purchases_approved_at');
            $table->integer('finance_approved_by')->unsigned()->nullable()->default(null)->after('is_finance_approved');
            $table->timestamp('finance_approved_at')->nullable()->default(null)->after('finance_approved_by');

            $table->foreign('stores_approved_by')->references('id')->on('users');
            $table->foreign('purchases_approved_by')->references('id')->on('users');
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
        Schema::table('purchase_requests', function (Blueprint $table) {
            Schema::disableForeignKeyConstraints();
            $table->dropForeign('purchase_requests_added_by_foreign');
            $table->dropForeign('purchase_requests_approved_by_foreign');
            $table->dropForeign('purchase_requests_stores_approved_by_foreign');
            $table->dropForeign('purchase_requests_purchases_approved_by_foreign');
            $table->dropForeign('purchase_requests_finance_approved_by_foreign');
            $table->dropColumn('is_stores_approved');
            $table->dropColumn('stores_approved_by');
            $table->dropColumn('stores_approved_at');
            $table->dropColumn('is_purchases_approved');
            $table->dropColumn('purchases_approved_by');
            $table->dropColumn('purchases_approved_at');
            $table->dropColumn('is_finance_approved');
            $table->dropColumn('finance_approved_by');
            $table->dropColumn('finance_approved_at');
            Schema::enableForeignKeyConstraints();
        });
    }
}
