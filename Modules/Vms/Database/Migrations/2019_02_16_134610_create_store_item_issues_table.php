<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStoreItemIssuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_item_issues', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('store_item_id')->unsigned();
            $table->integer('vehicle_id')->unsigned()->nullable();
            $table->decimal('quantity',19,4);
            $table->decimal('unit_price',19,4);
            $table->decimal('total_price',19,4);
            $table->text('issue_attachment')->nullable()->default(null);
            $table->text('issue_notes')->nullable()->default(null);
            $table->integer('added_by')->unsigned();

            $table->foreign('store_item_id')->references('id')->on('store_items');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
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
        Schema::dropIfExists('store_item_issues');
    }
}
