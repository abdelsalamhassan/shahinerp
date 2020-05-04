<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_invoices', function (Blueprint $table) {
            $table->increments('id');
            $table->string('invoice_number');
            $table->date('invoice_date');
            $table->integer('supplier_id')->unsigned();
            $table->decimal('total_amount', 19, 4)->default(0);
            $table->text('invoice_attachment')->nullable()->default(null);
            $table->text('invoice_notes')->nullable()->default(null);

            $table->boolean('is_saved')->default(false);
            $table->integer('saved_by')->unsigned()->nullable()->default(null);
            $table->timestamp('saved_at')->nullable()->default(null);

            $table->boolean('is_accounting_approved')->nullable()->default(null);
            $table->integer('accounting_approved_by')->unsigned()->nullable()->default(null);
            $table->timestamp('accounting_approved_at')->nullable()->default(null);

            $table->boolean('is_finance_approved')->nullable()->default(null);
            $table->integer('finance_approved_by')->unsigned()->nullable()->default(null);
            $table->timestamp('finance_approved_at')->nullable()->default(null);

            $table->integer('added_by')->unsigned();

            $table->foreign('supplier_id')->references('id')->on('maintenance_suppliers');
            $table->foreign('saved_by')->references('id')->on('users');
            $table->foreign('accounting_approved_by')->references('id')->on('users');
            $table->foreign('finance_approved_by')->references('id')->on('users');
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('maintenance_invoices');
        Schema::enableForeignKeyConstraints();
    }
}
