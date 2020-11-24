<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEstimateEnquiryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EstimateEnquiry', function (Blueprint $table) {
            $table->integer('EnquiryID')->unsigned();
            $table->integer('EstimateID')->unsigned();
            $table->softDeletes();

            $table->foreign('EnquiryID')->references('EnquiryID')->on('Enquiry');
            $table->foreign('EstimateID')->references('EstimateID')->on('Estimate');
//            $table->increments('id');

//            $table->timestamps();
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
        Schema::dropIfExists('EstimateEnquiry');
        Schema::enableForeignKeyConstraints();
    }
}
