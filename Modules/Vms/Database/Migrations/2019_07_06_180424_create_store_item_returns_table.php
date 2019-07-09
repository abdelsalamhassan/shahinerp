<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStoreItemReturnsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_item_returns', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('item_issue_id')->unsigned();
            $table->integer('item_entry_id')->unsigned();
            $table->integer('vehicle_id')->unsigned()->nullable();
            $table->integer('return_quantity');
            $table->decimal('return_unit_price',12,2);
            $table->decimal('return_total_price',12,2);
            $table->text('return_attachment')->nullable()->default(null);
            $table->text('return_notes')->nullable()->default(null);
            $table->integer('added_by')->unsigned();

            $table->foreign('item_issue_id')->references('id')->on('store_item_issues');
            $table->foreign('item_entry_id')->references('id')->on('store_item_entries');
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
        Schema::dropIfExists('store_item_returns');
    }
}
