<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnsToPurchaseRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_requests', function (Blueprint $table) {
            $table->boolean('is_cfo_approved')->nullable()->default(null)->after('finance_approved_at');
            $table->integer('cfo_approved_by')->unsigned()->nullable()->default(null)->after('is_cfo_approved');
            $table->timestamp('cfo_approved_at')->nullable()->default(null)->after('cfo_approved_by');

            $table->foreign('cfo_approved_by')->references('id')->on('users');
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
            //    Schema::disableForeignKeyConstraints();
            $table->dropForeign('purchase_requests_cfo_approved_by_foreign');
            // $table->dropColumn('is_cfo_approved');
            $table->dropColumn('cfo_approved_by');
            $table->dropColumn('cfo_approved_at');
            //    Schema::enableForeignKeyConstraints();
        });
    }
}
