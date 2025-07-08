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
        Schema::create('sales_quotation_reports', function (Blueprint $table) {
            $table->id();
            $table->integer('revision')->unsigned()->default(0);
            $table->integer('EnquiryID')->unsigned();
            $table->foreign('EnquiryID')->references('EnquiryID')->on('Enquiry');
            $table->integer('CustomerID')->unsigned()->nullable()->default(null);
            $table->foreign('CustomerID')->references('CustomerID')->on('Customer');
            $table->date('estimation_date');
            $table->decimal('estimation_cost', 15, 2);
            $table->date('quotation_date');
            $table->decimal('quotation_cost', 15, 2);
            $table->string('status');

            $table->integer('added_by')->unsigned();
            $table->foreign('added_by')->references('id')->on('users');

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
        Schema::dropIfExists('sales_quotation_reports');
    }
};
