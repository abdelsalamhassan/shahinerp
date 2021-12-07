<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNoticesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notices', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('invoice_id')->unsigned();
            $table->boolean('is_credit')->comment('True Decreases and False Increases Invoice Amount');
            $table->date('issue_date');
//            $table->integer('serial_number');
            $table->string('alpha_serial_number')->nullable()->default(null);
            $table->decimal('total_amount',15,4)->default(0);
            $table->decimal('total_discount',15,4)->default(0);
            $table->decimal('total_amount_no_vat',15,4)->default(0);
            $table->integer('amount_currency_id')->unsigned()->nullable()->default(null);
//            $table->decimal('vat_percentage',15,4)->default(0);
            $table->decimal('vat_amount',15,4)->default(0);
            $table->integer('vat_currency_id')->unsigned()->nullable()->default(null);
            $table->decimal('currency_rate',15,4)->default(0);
            $table->decimal('total_amount_with_vat',15,4)->default(0);
            $table->text('notes')->nullable()->default(null);
            $table->integer('created_by')->unsigned();
            $table->integer('saved_by')->unsigned()->nullable()->default(null);
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->timestamps();
            $table->softDeletes();
            $table->dateTime('saved_at')->nullable()->default(null);


            $table->foreign('invoice_id')->references('id')->on('invoices');
            $table->foreign('amount_currency_id')->references('id')->on('currencies');
            $table->foreign('vat_currency_id')->references('id')->on('currencies');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('saved_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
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
        Schema::dropIfExists('notices');
        Schema::enableForeignKeyConstraints();
    }
}
