<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVehicleMaintenanceJobOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicle_maintenance_job_orders', function (Blueprint $table) {
            $table->increments('id');
            $table->string('job_order_number')->unique();
            $table->date('job_order_date');
            $table->integer('vehicle_id')->unsigned();
            $table->integer('km_reading')->default(1);
            $table->integer('driver_id')->unsigned();
            $table->text('job_order_problem')->nullable()->default(null);
            $table->text('inspection_before_work')->nullable()->default(null);
            $table->text('work_performed')->nullable()->default(null);
            $table->text('inspection_after_work')->nullable()->default(null);
//            $table->text('job_order_notes')->nullable()->default(null);
            $table->text('job_order_attachment')->nullable()->default(null);
            $table->decimal('total_amount',19,4)->default(0);
            $table->boolean('is_closed')->default(false);
            $table->timestamp('closed_at')->nullable()->default(null);
            $table->integer('closed_by')->unsigned()->nullable()->default(null);
            $table->integer('added_by')->unsigned();

            $table->foreign('added_by')->references('id')->on('users');
            $table->foreign('closed_by')->references('id')->on('users');
            $table->foreign('driver_id')->references('id')->on('vehicle_drivers');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');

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
        Schema::dropIfExists('vehicle_maintenance_job_orders');
        Schema::enableForeignKeyConstraints();
    }
}
