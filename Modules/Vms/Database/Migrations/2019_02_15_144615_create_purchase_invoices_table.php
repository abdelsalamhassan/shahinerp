<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePurchaseInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_invoices', function (Blueprint $table) {
            $table->increments('id');
            $table->string('invoice_number');
            $table->date('invoice_date');
            $table->integer('supplier_id')->unsigned();
            $table->decimal('total_amount', 19, 4)->default(0);
            $table->text('invoice_attachment')->nullable()->default(null);
            $table->text('invoice_notes')->nullable()->default(null);
            $table->boolean('is_saved')->default(false);
            $table->timestamp('saved_at')->nullable()->default(null);
            $table->integer('added_by')->unsigned();

            $table->foreign('supplier_id')->references('id')->on('store_suppliers');
            $table->foreign('added_by')->references('id')->on('users');

//            $table->unique(['invoice_number','supplier_id'],'unique_invoice_no_for_supplier');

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
        Schema::dropIfExists('purchase_invoices');
        Schema::enableForeignKeyConstraints();
    }
}
