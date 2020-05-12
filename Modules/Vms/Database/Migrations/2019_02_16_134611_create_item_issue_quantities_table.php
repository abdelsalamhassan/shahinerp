<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateItemIssueQuantitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('item_issue_quantities', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('item_issue_id')->unsigned();
            $table->integer('quantity_id')->unsigned();
            $table->decimal('issue_quantity',19,4);
            $table->decimal('issue_unit_price',19,4);
            $table->integer('added_by')->unsigned();

            $table->foreign('item_issue_id')->references('id')->on('store_item_issues');
            $table->foreign('quantity_id')->references('id')->on('store_item_quantities');
            $table->foreign('added_by')->references('id')->on('users');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('item_issue_quantities');
    }
}
