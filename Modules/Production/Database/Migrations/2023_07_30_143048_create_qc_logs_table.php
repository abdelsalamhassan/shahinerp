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
        Schema::create('qc_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('item_id')->unsigned()->nullable();
//            $table->integer('accessory_item_id')->unsigned()->nullable();
            $table->string('item_type');
            $table->string('status');
            $table->integer('qc_status_id')->unsigned();
            $table->integer('qc_by_id')->unsigned();

//            $table->foreign('piece_id')->references('id')->on('pieces');
            $table->foreign('qc_status_id')->references('id')->on('qc_statuses');
            $table->foreign('qc_by_id')->references('id')->on('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('qc_logs');
    }
};
