<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('addressable_id')->unsigned();
            $table->string('addressable_id');
            $table->integer('country_id')->unsigned();
            $table->integer('city_id')->unsigned();
            $table->string('district_name');
            $table->string('street_name');
            $table->string('addressable_id');
            $table->string('building_number');
            $table->string('postal_code');
            $table->string('po_box_number')->comment('Post office box Number');
            $table->string('other_ref_id');
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->softDeletes();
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('addresses');
        Schema::enableForeignKeyConstraints();
    }
}
