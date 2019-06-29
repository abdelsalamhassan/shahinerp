<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStoreItemTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('store_item_types', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('item_classification_id')->unsigned();
            $table->string('item_type_ar')->unique();
            $table->string('item_type_en')->unique();
            $table->integer('added_by')->unsigned();
            $table->foreign('item_classification_id')->references('id')->on('store_item_classifications');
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
        Schema::dropIfExists('store_item_types');
    }
}
