<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceServiceIssuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_service_issues', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('service_id')->unsigned();
            $table->integer('service_invoice_id')->unsigned();
            $table->integer('issue_order_id')->unsigned();
            $table->integer('maintenance_machine_id')->unsigned()->nullable();
            $table->integer('received_by')->unsigned()->nullable();

            $table->decimal('service_quantity', 19, 4);
            $table->decimal('s_total_price', 19, 4);
            $table->text('service_notes')->nullable();

            $table->foreign('service_id')->references('id')->on('maintenance_services');
            $table->foreign('service_invoice_id')->references('id')->on('maintenance_service_invoices');
            $table->foreign('issue_order_id')->references('id')->on('maintenance_issue_orders');
            $table->foreign('maintenance_machine_id')->references('id')->on('maintenance_machines');

            $table->integer('order_paper_serial')->nullable();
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
        Schema::dropIfExists('maintenance_service_issues');
    }
}
