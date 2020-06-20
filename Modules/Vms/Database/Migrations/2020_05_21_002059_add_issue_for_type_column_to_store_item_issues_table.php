<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIssueForTypeColumnToStoreItemIssuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('store_item_issues', function (Blueprint $table) {

//            Schema::disableForeignKeyConstraints();
            $table->string('issued_for_type')->after('vehicle_id');
            $table->dropForeign(['vehicle_id']);
            $table->renameColumn('vehicle_id', 'issued_for_id');
//            Schema::enableForeignKeyConstraints();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('store_item_issues', function (Blueprint $table) {
            $table->renameColumn('issued_for_id', 'vehicle_id');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->dropColumn('issued_for_type');
        });
    }
}
