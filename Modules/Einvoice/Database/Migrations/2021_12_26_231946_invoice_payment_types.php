<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class InvoicePaymentTypes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('invoice_payment_types', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('invoice_id')->unsigned();
            $table->integer('payment_type_id')->unsigned();

            $table->foreign('invoice_id')->references('id')->on('invoices');
            $table->foreign('payment_type_id')->references('id')->on('payment_types');
        });
        DB::statement('insert into invoice_payment_types(invoice_id,payment_type_id) select id,payment_type_id from invoices');
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign('invoices_payment_type_id_foreign');
            $table->dropColumn('payment_type_id');
        });
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::table('invoices', function (Blueprint $table) {
            $table->integer('payment_type_id')->unsigned()->nullable()->default(null)->after('hash');
            $table->foreign('payment_type_id')->references('id')->on('payment_types');
        });
        Schema::dropIfExists('invoice_payment_types');
        Schema::enableForeignKeyConstraints();
    }
}
