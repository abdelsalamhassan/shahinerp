<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceServiceInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_service_invoices', function (Blueprint $table) {

            $table->increments('id');
            $table->unsignedBigInteger('service_id')->unsigned();
            $table->integer('s_pr_paper_serial')->nullable();

            $table->decimal('s_unit_quantity', 19, 4);
            $table->decimal('s_unit_quantity_price', 19, 4);
            $table->decimal('s_total_price', 19, 4);// total price = unit  quantity * unit price

            $table->decimal('s_discount', 19, 4);
            $table->decimal('s_total_with_discount', 19, 4);

//            $table->decimal('s_price_with_taxes', 19, 4);
//            $table->decimal('s_vat_percentage', 19, 4);
//            $table->decimal('s_vat_amount', 19, 4);
//            $table->decimal('s_price_discount', 19, 4);


            $table->decimal('s_price_with_vat', 19, 4);
            $table->decimal('s_vat_price', 19, 4);
            $table->decimal('s_vat_total_price', 19, 4);
            $table->decimal('vat_percentage', 19, 4)->nullable();

            $table->decimal('s_available_quantity', 19, 4)->nullable();
            $table->decimal('s_invoice_discount', 19, 4)->nullable();
            $table->boolean('s_is_approved')->default(false);

            $table->integer('s_request_id')->unsigned()->nullable();
            $table->foreign('s_request_id')->references('id')->on('maintenance_purchase_requests');

            $table->foreign('service_id')->references('id')->on('maintenance_services');

            $table->integer('maintenance_machine_id')->unsigned()->nullable();
            $table->foreign('maintenance_machine_id')->references('id')->on('maintenance_machines');

            $table->integer('s_invoice_id')->unsigned();
            $table->foreign('s_invoice_id')->references('id')->on('maintenance_invoices');
            $table->text('service_notes')->nullable();

            $table->integer('added_by')->unsigned();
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
        Schema::dropIfExists('maintenance_service_invoices');
    }
}
