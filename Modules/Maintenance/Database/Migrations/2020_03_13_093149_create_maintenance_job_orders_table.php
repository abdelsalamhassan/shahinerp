<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceJobOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_job_orders', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('location_id')->unsigned()->nullable();
            $table->foreign('location_id')->references('id')->on('maintenance_work_locations');
            $table->string('job_order_number')->unique();
            $table->date('job_order_date')->nullable();
            $table->text('job_order_problem')->nullable();
            $table->text('inspection_before_work')->nullable();
            $table->text('work_performed')->nullable();
            $table->text('inspection_after_work')->nullable();
            $table->text('job_order_attachment')->nullable();
            $table->decimal('total_amount', 19, 4)->default(0);
            $table->boolean('is_closed')->default(false);
            $table->timestamp('closed_at')->nullable();
            $table->integer('closed_by')->unsigned()->nullable();
            $table->integer('added_by')->unsigned();
            $table->integer('work_received_by')->unsigned()->nullable();

            $table->foreign('added_by')->references('id')->on('users');
            $table->foreign('closed_by')->references('id')->on('users');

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
        Schema::dropIfExists('maintenance_job_orders');
        Schema::enableForeignKeyConstraints();
    }
}
