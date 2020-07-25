<?php

use Illuminate\Database\Query\Expression;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJobOrderWorksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job_order_works', function (Blueprint $table) {
            $hrdb = DB::connection('mysql2')->getDatabaseName();
            $table->increments('id');
            $table->integer('job_order_id')->unsigned();
            $table->integer('employee_id');
            $table->text('work_description');
            $table->decimal('total_salary',19,4);
            $table->decimal('shift_hours',19,4);
            $table->decimal('hour_salary',19,4);
            $table->tinyInteger('work_hours')->unsigned();
            $table->tinyInteger('work_minutes')->unsigned();
            $table->decimal('total_work_cost',19,4);
            $table->integer('added_by')->unsigned();

            $table->foreign('added_by')->references('id')->on('users');
            $table->foreign('job_order_id')->references('id')->on('vehicle_maintenance_job_orders');
//            $table->foreign('employee_id')->references('id')->on(new Expression($hrdb.".hs_hr_employee"));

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
        Schema::dropIfExists('job_order_works');
    }
}
