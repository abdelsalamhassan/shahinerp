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
            $table->integer('pr_paper_serial');
            $table->string('service_description')->nullable();
            $table->text('service_notes')->nullable();
            $table->decimal('primary_unit_quantity', 19, 4)->nullable();
            $table->decimal('unit_quantity_coefficient', 19, 4)->nullable();
            $table->decimal('secondary_unit_quantity', 19, 4)->nullable();
            $table->decimal('primary_unit_price', 19, 4)->nullable();
            $table->decimal('secondary_unit_price', 19, 4)->nullable();
            $table->decimal('total_price', 19, 4);
//            $table->boolean('is_approved')->default(false);
            $table->text('service_attachment')->nullable();

            $table->integer('request_id')->unsigned()->nullable();
            $table->foreign('request_id')->references('id')->on('maintenance_purchase_requests');

            $table->integer('maintenance_machine_id')->unsigned();
            $table->foreign('maintenance_machine_id')->references('id')->on('maintenance_machines');

            $table->integer('invoice_id')->unsigned();
            $table->foreign('invoice_id')->references('id')->on('maintenance_invoices');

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
