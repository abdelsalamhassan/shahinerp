<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceRequestLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_request_logs', function (Blueprint $table) {

            $table->increments('id');
            $table->integer('problem_id')->unsigned()->nullable();

            $table->longText('work_performed')->nullable();
            $table->text('inspection_after_work')->nullable();

            $table->integer('finished_by')->unsigned()->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->boolean('is_finished')->nullable();

            $table->integer('received_by')->unsigned()->nullable();
            $table->timestamp('received_at')->nullable();
            $table->boolean('is_received')->nullable();

            $table->integer('reopened_by')->unsigned()->nullable();
            $table->timestamp('reopened_at')->nullable();

            $table->decimal('total_cost', 19, 4)->default(0);
            $table->decimal('maintenance_time', 19, 2)->default(0);

           
            $table->foreign('reopened_by')->references('id')->on('users');
            $table->foreign('received_by')->references('id')->on('users');
            $table->foreign('finished_by')->references('id')->on('users');
            $table->foreign('problem_id')->references('id')->on('maintenance_requests');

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
        Schema::dropIfExists('maintenance_request_logs');
        Schema::enableForeignKeyConstraints();
    }
}
