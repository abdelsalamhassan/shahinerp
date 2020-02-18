<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKitchenIssuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kitchen_issues', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('item_id')->unsigned();
            $table->foreign('item_id')->references('id')->on('kitchen_items');
            $table->integer('issue_order_id')->unsigned();
            $table->foreign('issue_order_id')->references('id')->on('kitchen_issue_orders');
            $table->decimal('total_secondary_quantity',19,4);
            $table->decimal('total_price',19,4);
            $table->text('issue_notes')->nullable()->default(null);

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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('kitchen_issues');
        Schema::enableForeignKeyConstraints();
    }
}
