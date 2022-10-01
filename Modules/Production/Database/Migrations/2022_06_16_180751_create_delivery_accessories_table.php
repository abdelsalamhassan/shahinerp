<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDeliveryAccessoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_accessories', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('delivery_id')->unsigned();
            $table->integer('accessory_id')->unsigned();
            $table->integer('issue_quantity');
            $table->string('item_type');
            $table->integer('qc_status_id')->nullable()->default(null)->unsigned();
            $table->integer('accessory_qc_check_by')->nullable()->unsigned();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('delivery_id')->references('id')->on('deliveries');
            $table->foreign('qc_status_id')->references('id')->on('qc_statuses');
            $table->foreign('accessory_qc_check_by')->references('id')->on('users');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('delivery_accessories');
    }
}
