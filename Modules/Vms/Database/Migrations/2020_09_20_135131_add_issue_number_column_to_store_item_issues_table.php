<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIssueNumberColumnToStoreItemIssuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('store_item_issues', function (Blueprint $table) {
            $table->string('issue_number')->after('issue_date')->nullable()->default(null)/*->unique()*/;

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
            $table->dropUnique('store_item_issues_issue_number_unique');
            $table->dropColumn('issue_number');
        });
    }
}
