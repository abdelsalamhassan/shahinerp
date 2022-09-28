<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAccessoryRetrievesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accessory_retrieves', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('retrieve_id')->unsigned();
            $table->integer('accessory_id')->unsigned();
            $table->integer('retrieve_quantity');
            $table->string('item_type');
            $table->integer('qc_status_id')->nullable()->default(null)->unsigned();
            $table->integer('accessory_qc_check_by')->nullable()->unsigned();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('retrieve_id')->references('id')->on('retrieves');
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
        Schema::dropIfExists('accessory_retrieves');
    }
}
