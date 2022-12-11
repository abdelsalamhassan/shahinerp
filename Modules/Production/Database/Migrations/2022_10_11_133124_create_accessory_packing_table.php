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

        Schema::create('accessory_packing', function (Blueprint $table) {
            $table->increments('id');
            $table->bigInteger('packing_id')->unsigned();
            $table->integer('accessory_id')->unsigned();
            $table->integer('issue_quantity');
            $table->string('item_type');
            $table->integer('qc_status_id')->nullable()->default(null)->unsigned();
            $table->integer('accessory_qc_check_by')->nullable()->unsigned();

            $table->foreign('packing_id')->references('id')->on('packings');
            $table->foreign('qc_status_id')->references('id')->on('qc_statuses');
            $table->foreign('accessory_qc_check_by')->references('id')->on('users');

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
        Schema::dropIfExists('accessory_packing');
    }
};
