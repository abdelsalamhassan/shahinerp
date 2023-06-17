<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sandwich_panel_retrieve', function (Blueprint $table) {
            $table->increments('id');
            $table->bigInteger('retrieve_id')->unsigned();
            $table->integer('item_id')->unsigned();
            $table->integer('retrieve_quantity');
            $table->integer('qc_status_id')->nullable()->default(null)->unsigned();
            $table->integer('item_qc_check_by')->nullable()->unsigned();

            $table->foreign('retrieve_id')->references('id')->on('retrieves');
            $table->foreign('qc_status_id')->references('id')->on('qc_statuses');
            $table->foreign('item_qc_check_by')->references('id')->on('users');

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
        Schema::dropIfExists('sandwich_panel_retrieve');
    }
};
