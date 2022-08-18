<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCustodyInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('custody_invoices', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('custody_id')->unsigned();
            $table->string('invoice_number');
            $table->string('purchase_request_number')->nullable();
            $table->string('department')->nullable();
            $table->date('invoice_date');
            $table->string('supplier');
            $table->decimal('total_price',19,4)->default(0);
            $table->text('invoice_attachment')->nullable()->default(null);
            $table->text('invoice_notes')->nullable()->default(null);

            $table->integer('added_by')->unsigned();
            $table->foreign('added_by')->references('id')->on('users');
            $table->foreign('custody_id')->references('id')->on('custodies');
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
        Schema::dropIfExists('custody_invoices');
        Schema::enableForeignKeyConstraints();
    }
}
