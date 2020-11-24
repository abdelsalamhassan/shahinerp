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
        Schema::create('estimate_enquiry', function (Blueprint $table) {
            $table->integer('EnquiryID');
            $table->integer('EstimateID');

            $table->foreign('EnquiryID')->references('EnquiryID')->on('enquiries');
            $table->foreign('EstimateID')->references('EstimateID')->on('estimates');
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
        Schema::dropIfExists('estimate_enquiry');
    }
}
