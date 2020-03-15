<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_requests', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('request_number');
            $table->enum('request_status',['under_review','is_approved','refuse'])->default('under_review');
            $table->longText('request_note');
            $table->integer('client_punch_number');
            $table->text('request_attachment')->nullable()->default(null);
            $table->text('machine_request_description');

           $table->integer('maintenance_machine_id')->unsigned()->nullable();
           $table->foreign('maintenance_machine_id')->references('id')->on('maintenance_machines')->onDelete('set null');//machines foreign key

            $table->integer('added_by')->unsigned()->nullable();
            $table->foreign('added_by')->references('id')->on('users')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('maintenance_requests');
    }
}
