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
            $table->longText('problem')->nullable();
            $table->text('inspection_before_work')->nullable();
            $table->text('request_attachment')->nullable();
            $table->longText('work_performed')->nullable();

            // $table->boolean('status')->default(0);

            // $table->tinyInteger('is_accept')->default(0);
            $table->integer('maintenance_machine_id')->unsigned()->nullable();

            $table->boolean('problem_history');
            $table->integer('problem_id')->unsigned()->nullable();

            $table->integer('added_by')->unsigned()->nullable();

            $table->integer('accepted_by')->unsigned()->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->boolean('is_accepted')->nullable();

            $table->integer('finished_by')->unsigned()->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->boolean('is_finished')->nullable();

            $table->integer('received_by')->unsigned()->nullable();
            $table->timestamp('received_at')->nullable();
            $table->boolean('is_received')->nullable();

            $table->integer('reopend_by')->unsigned()->nullable();
            $table->timestamp('reopend_at')->nullable();

            $table->timestamp('closed_at')->nullable();
            $table->boolean('is_closed')->nullable();

            $table->decimal('total_cost', 19, 4)->default(0);
            $table->decimal('maintenance_time', 19, 2)->default(0);

            $table->foreign('reopend_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('received_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('finished_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('accepted_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('added_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('maintenance_machine_id')->references('id')->on('maintenance_machines')->onDelete('set null');
            $table->foreign('problem_id')->references('id')->on('maintenance_requests')->onDelete('set null');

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
