<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnsToMaintenancePurchaseRequests extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('maintenance_purchase_requests', function (Blueprint $table) {
            $table->boolean('is_closed')->nullable();
            $table->integer('closed_by')->unsigned()->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->foreign('closed_by')->references('id')->on('users');
            $table->boolean('urgent')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('maintenance_purchase_requests', function (Blueprint $table) {
            $table->dropForeign(['closed_by']);
            $table->dropColumn('is_closed');
            $table->dropColumn('closed_by');
            $table->dropColumn('closed_at');
            $table->dropColumn('urgent');
        });
    }
}
