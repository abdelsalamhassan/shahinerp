<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceRequestsTable extends Migration
{
    public function up()
    {
        Schema::create('maintenance_requests', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('request_number')->unique();
            $table->date('request_date');
            $table->integer('maintenance_machine_id')->unsigned();
            $table->longText('problem')->nullable();
            $table->text('request_attachment')->nullable();
            $table->integer('added_by')->unsigned();

            $table->text('inspection_before_work')->nullable();
            $table->integer('accepted_by')->unsigned()->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->boolean('is_accepted')->nullable();
            $table->boolean('problem_history')->nullable();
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

            $table->timestamp('closed_at')->nullable();
            $table->boolean('is_closed')->nullable();
            $table->integer('closed_by')->unsigned()->nullable();

            $table->decimal('total_cost', 19, 4)->default(0);
            $table->decimal('maintenance_time', 19, 2)->default(0);

            $table->foreign('closed_by')->references('id')->on('users');
            $table->foreign('reopened_by')->references('id')->on('users');
            $table->foreign('received_by')->references('id')->on('users');
            $table->foreign('finished_by')->references('id')->on('users');
            $table->foreign('accepted_by')->references('id')->on('users');
            $table->foreign('added_by')->references('id')->on('users');
            $table->foreign('maintenance_machine_id')->references('id')->on('maintenance_machines');
            $table->foreign('problem_id')->references('id')->on('maintenance_requests');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('maintenance_requests');
        Schema::enableForeignKeyConstraints();
    }
}
