<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceRequestsTable extends Migration
{

    public function up()
    {
        Schema::create(/**
         * @param Blueprint $table
         */
            'maintenance_requests', function (Blueprint $table)  {
            $table->increments('id');
            $table->integer('request_number');
            $table->string('problem_history')->default('new');

         // $table->enum('problem_history' , array('new', 'old'))->default('new');
        //    $table->longText('request_note')->default(null);
            $table->text('request_attachment')->nullable()->default(null);
            $table->longText('machine_request_description');

            $table->boolean('status')->default(0);

            $table->tinyInteger('is_accept')->default(0);
           $table->integer('maintenance_machine_id')->unsigned()->nullable();
           $table->foreign('maintenance_machine_id')->references('id')->on('maintenance_machines')->onDelete('set null');//machines foreign key

            $table->integer('added_by')->unsigned()->nullable();
            $table->foreign('added_by')->references('id')->on('users')->onDelete('set null');

            $table->timestamps();
        });
   //   DB::statement("ALTER TABLE ".$this->set_schema_table." CHANGE COLUMN request_status ENUM('PROGRESS', 'STOPPED', 'COMPLETED','PASSED') NOT NULL DEFAULT 'PROGRESS'");
    }


    public function down()
    {

        Schema::dropIfExists('maintenance_requests');
    }
}
