<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ModifyInvoiceMailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::disableForeignKeyConstraints();
        Schema::table('invoice_mails',function (Blueprint $table){
            $table->dropForeign('invoice_mails_invoice_id_foreign');
            $table->string('mailable_type')->default('Invoice')->after('invoice_id');
            $table->renameColumn('invoice_id', 'mailable_id');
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
        Schema::table('invoice_mails', function (Blueprint $table) {
            $table->dropColumn('mailable_type');
            $table->renameColumn( 'mailable_id','invoice_id');
            $table->foreign('invoice_id')->references('id')->on('invoices');
        });
        Schema::enableForeignKeyConstraints();
    }
}
