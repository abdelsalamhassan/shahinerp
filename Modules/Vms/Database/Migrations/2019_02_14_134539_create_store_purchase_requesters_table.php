<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStorePurchaseRequestersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_purchase_requesters', function (Blueprint $table) {
            $table->increments('id');

            $table->string('purchase_requester_ar')->unique();
            $table->string('purchase_requester_en')->unique();
            $table->integer('added_by')->unsigned();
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('store_purchase_requesters');
        Schema::enableForeignKeyConstraints();
    }
}
