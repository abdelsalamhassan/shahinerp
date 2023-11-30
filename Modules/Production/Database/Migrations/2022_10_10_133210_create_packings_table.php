<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePackingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('packings', function (Blueprint $table) {
            $table->id();
            $table->string('packing_barcode')->unique();
            $table->string('packing_date');
            $table->integer('job_id')->unsigned();
            $table->string('packing_note_number')->nullable();
            $table->string('packing_attachment')->nullable();

            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->integer('saved_by')->unsigned()->nullable()->default(null);
            $table->dateTime('saved_at')->nullable()->default(null);
            $table->text('notes')->nullable()->default(null);
            $table->tinyInteger('is_storing')->default(0);
            $table->tinyInteger('in_store')->default(0);
            $table->tinyInteger('out_of_store')->default(0);
            $table->tinyInteger('out_qc_check')->default(0);
            $table->tinyInteger('is_shipping')->default(0);
            $table->tinyInteger('is_delivered')->default(0);
            $table->integer('delivery_qc_status_id')->unsigned()->nullable()->default(null);
            $table->integer('return_qc_status_id')->unsigned()->nullable()->default(null);
            $table->tinyInteger('is_returned')->default(0);

            $table->foreign('job_id')->references('id')->on('jobs');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->foreign('saved_by')->references('id')->on('users');
            $table->foreign('delivery_qc_status_id')->references('id')->on('qc_statuses');
            $table->foreign('return_qc_status_id')->references('id')->on('qc_statuses');
            $table->softDeletes();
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('packings');
        Schema::enableForeignKeyConstraints();
    }
}
