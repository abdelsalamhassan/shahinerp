<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStoreItemTrademarksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_item_trademarks', function (Blueprint $table) {
            $table->increments('id');

            $table->string('item_trademark_ar')->unique();
            $table->string('item_trademark_en')->unique();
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
        Schema::dropIfExists('store_item_trademarks');
    }
}
