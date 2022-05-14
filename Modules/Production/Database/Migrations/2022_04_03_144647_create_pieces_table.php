<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePiecesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pieces', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('file_id')->unsigned()->nullable()->default(null);
            $table->integer('mark_id')->unsigned();
            $table->integer('status_id')->unsigned()->default(1);

//            $table->dateTime('fit_up_receive_date')->nullable()->default(null);
//            $table->integer('fit_up_receive_by')->unsigned()->nullable()->default(null);
            $table->dateTime('fit_up_complete_date')->nullable()->default(null);
            $table->integer('fit_up_complete_by')->unsigned()->nullable()->default(null);
            $table->boolean('fit_up_qc_inspect_status')->nullable()->default(null);
            $table->dateTime('fit_up_qc_inspect_date')->nullable()->default(null);
            $table->integer('fit_up_qc_inspect_by')->unsigned()->nullable()->default(null);

//            $table->dateTime('welding_receive_date')->nullable()->default(null);
//            $table->integer('welding_receive_by')->unsigned()->nullable()->default(null);
            $table->dateTime('welding_complete_date')->nullable()->default(null);
            $table->integer('welding_complete_by')->unsigned()->nullable()->default(null);
            $table->boolean('welding_qc_inspect_status')->nullable()->default(null);
            $table->dateTime('welding_qc_inspect_date')->nullable()->default(null);
            $table->integer('welding_qc_inspect_by')->unsigned()->nullable()->default(null);

            $table->boolean('is_galvanization_required')->nullable()->default(null);
//            $table->dateTime('galvanization_receive_date')->nullable()->default(null);
//            $table->integer('galvanization_receive_by')->unsigned()->nullable()->default(null);
            $table->dateTime('galvanization_complete_date')->nullable()->default(null);
            $table->integer('galvanization_complete_by')->unsigned()->nullable()->default(null);
            $table->boolean('galvanization_qc_inspect_status')->nullable()->default(null);
            $table->dateTime('galvanization_qc_inspect_date')->nullable()->default(null);
            $table->integer('galvanization_qc_inspect_by')->unsigned()->nullable()->default(null);

//            $table->dateTime('painting_receive_date')->nullable()->default(null);
//            $table->integer('painting_receive_by')->unsigned()->nullable()->default(null);
            $table->dateTime('painting_complete_date')->nullable()->default(null);
            $table->integer('painting_complete_by')->unsigned()->nullable()->default(null);
            $table->boolean('painting_qc_inspect_status')->nullable()->default(null);
            $table->dateTime('painting_qc_inspect_date')->nullable()->default(null);
            $table->integer('painting_qc_inspect_by')->unsigned()->nullable()->default(null);

//            $table->dateTime('delivery_receive_date')->nullable()->default(null);
//            $table->integer('delivery_receive_by')->unsigned()->nullable()->default(null);
            $table->dateTime('delivery_complete_date')->nullable()->default(null);
            $table->integer('delivery_complete_by')->unsigned()->nullable()->default(null);

            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('file_id')->references('id')->on('tekla_files');
            $table->foreign('mark_id')->references('id')->on('piece_marks');
            $table->foreign('status_id')->references('id')->on('statuses');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');

//            $table->foreign('fit_up_receive_by')->references('id')->on('users');
            $table->foreign('fit_up_complete_by')->references('id')->on('users');
            $table->foreign('fit_up_qc_inspect_by')->references('id')->on('users');
//            $table->foreign('welding_receive_by')->references('id')->on('users');
            $table->foreign('welding_complete_by')->references('id')->on('users');
            $table->foreign('welding_qc_inspect_by')->references('id')->on('users');
//            $table->foreign('galvanization_receive_by')->references('id')->on('users');
            $table->foreign('galvanization_complete_by')->references('id')->on('users');
            $table->foreign('galvanization_qc_inspect_by')->references('id')->on('users');
//            $table->foreign('painting_receive_by')->references('id')->on('users');
            $table->foreign('painting_complete_by')->references('id')->on('users');
            $table->foreign('painting_qc_inspect_by')->references('id')->on('users');
//            $table->foreign('delivery_receive_by')->references('id')->on('users');
            $table->foreign('delivery_complete_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pieces');
    }
}
