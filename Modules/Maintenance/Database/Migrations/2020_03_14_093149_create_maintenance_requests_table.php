<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceRequestsTable extends Migration
{

    public function up()
    {
        Schema::create('maintenance_requests', function (Blueprint $table)  {
            $table->increments('id');
            $table->integer('request_number')->unique();
            $table->boolean('problem_history')->default(true);
            $table->date('request_date');

            $table->text('request_note')->default(null);
            $table->text('request_attachment')->nullable()->default(null);
            $table->longText('machine_request_description');

            $table->boolean('status')->default(0);

            $table->tinyInteger('is_accept')->default(0);
           $table->integer('maintenance_machine_id')->unsigned()->nullable();
           $table->foreign('maintenance_machine_id')->references('id')->on('maintenance_machines')->onDelete('set null');//machines foreign key

            $table->integer('added_by')->unsigned()->nullable();
            $table->foreign('added_by')->references('id')->on('users')->onDelete('set null');

            $table->timestamps();
            $table->softDeletes();
        });
    }


    public function down()
    {

        Schema::dropIfExists('maintenance_requests');
    }
}
