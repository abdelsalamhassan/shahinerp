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
            // $table->integer('qc_status_id')->unsigned()->default(1);
            // $table->foreign('qc_status_id')->references('id')->on('qc_statuses');

            //   *******       Fit Up   *******  //
//            $table->dateTime('fit_up_receive_date')->nullable()->default(null);
//            $table->integer('fit_up_receive_by')->unsigned()->nullable()->default(null);
            $table->dateTime('fit_up_complete_date')->nullable()->default(null)->nullable();
            $table->integer('fit_up_complete_by')->unsigned()->nullable()->default(null);
            // $table->boolean('fit_up_qc_inspect_status')->nullable()->default(null); // Move To QcStatus
            $table->integer('fit_up_qc_inspect_status')->unsigned()->nullable()->default(null);
            $table->foreign('fit_up_qc_inspect_status')->references('id')->on('qc_statuses');
            $table->string('fitup_qc_inspect_note')->nullable()->default(null);
            $table->dateTime('fit_up_qc_inspect_date')->nullable()->default(null);
            $table->integer('fit_up_qc_inspect_by')->unsigned()->nullable()->default(null);
            $table->integer('fitup_area_id')->unsigned()->nullable()->default(null);
            $table->foreign('fitup_area_id')->references('id')->on('areas');

            //   *******       Welding  *******  //
//            $table->dateTime('welding_receive_date')->nullable()->default(null);
//            $table->integer('welding_receive_by')->unsigned()->nullable()->default(null);
            $table->dateTime('welding_complete_date')->nullable()->default(null);
            $table->integer('welding_complete_by')->unsigned()->nullable()->default(null);
            // $table->boolean('welding_qc_inspect_status')->nullable()->default(null);    // Move To QcStatus
            $table->integer('welding_qc_inspect_status')->unsigned()->nullable()->default(null);
            $table->foreign('welding_qc_inspect_status')->references('id')->on('qc_statuses');
            $table->string('welding_qc_inspect_note')->nullable()->default(null);
            $table->dateTime('welding_qc_inspect_date')->nullable()->default(null);
            $table->integer('welding_qc_inspect_by')->unsigned()->nullable()->default(null);
            $table->integer('welding_area_id')->unsigned()->nullable()->default(null);
            $table->foreign('welding_area_id')->references('id')->on('areas');

            //   *******       Galvanization  *******  //
            $table->boolean('is_galvanization_required')->nullable()->default(null);
            $table->dateTime('galvanization_shipping_date')->nullable()->default(null);
            $table->dateTime('galvanization_receive_date')->nullable()->default(null);
            $table->integer('galvanization_receive_by')->unsigned()->nullable()->default(null);

            $table->dateTime('galvanization_complete_date')->nullable()->default(null);
            $table->integer('galvanization_complete_by')->unsigned()->nullable()->default(null);
            // $table->boolean('galvanization_qc_inspect_status')->nullable()->default(null);    // Move To QcStatus
            $table->integer('galvanization_qc_inspect_status_befor')->unsigned()->nullable()->default(null);
            $table->foreign('galvanization_qc_inspect_status_befor')->references('id')->on('qc_statuses');
            $table->string('galvanization_qc_inspect_befor_note')->nullable()->default(null);
            $table->dateTime('galvanization_qc_inspect_status_befor_date')->nullable()->default(null);

            $table->integer('galvanization_qc_inspect_status_after')->unsigned()->nullable()->default(null);
            $table->foreign('galvanization_qc_inspect_status_after')->references('id')->on('qc_statuses');
            $table->string('galvanization_qc_inspect_after_note')->nullable()->default(null);
            $table->dateTime('galvanization_qc_inspect_status_after_date')->nullable()->default(null);
            $table->dateTime('galvanization_qc_inspect_date')->nullable()->default(null);
            $table->integer('galvanization_qc_inspect_by')->unsigned()->nullable()->default(null);


            //   *******       Painting  *******  //
//            $table->dateTime('painting_receive_date')->nullable()->default(null);
//            $table->integer('painting_receive_by')->unsigned()->nullable()->default(null);
            $table->dateTime('painting_complete_date')->nullable()->default(null);
            $table->integer('painting_complete_by')->unsigned()->nullable()->default(null);
            // $table->boolean('painting_qc_inspect_status')->nullable()->default(null);    //  // Move To QcStatus
            $table->integer('painting_qc_inspect_status')->unsigned()->nullable()->default(null);
            $table->foreign('painting_qc_inspect_status')->references('id')->on('qc_statuses');
            $table->string('painting_qc_inspect_note')->nullable()->default(null);
            $table->dateTime('painting_qc_inspect_date')->nullable()->default(null);
            $table->integer('painting_qc_inspect_by')->unsigned()->nullable()->default(null);

            //   *******       Shipping  *******  //
//            $table->dateTime('shipping_receive_date')->nullable()->default(null);
           $table->integer('shipping_receive_by')->unsigned()->nullable()->default(null);
            $table->dateTime('shipping_complete_date')->nullable()->default(null);
            $table->integer('shipping_complete_by')->unsigned()->nullable()->default(null);
            // $table->boolean('shipping_qc_inspect_status')->nullable()->default(null);    //  // Move To QcStatus
            $table->integer('shipping_qc_inspect_status')->unsigned()->nullable()->default(null);
            $table->foreign('shipping_qc_inspect_status')->references('id')->on('qc_statuses');
            $table->string('shipping_qc_inspect_note')->nullable()->default(null);
            $table->dateTime('shipping_qc_inspect_date')->nullable()->default(null);
            $table->integer('shipping_qc_inspect_by')->unsigned()->nullable()->default(null);

              //   *******       Delivery  *******  //
//            $table->dateTime('delivery_receive_date')->nullable()->default(null);
//            $table->integer('delivery_receive_by')->unsigned()->nullable()->default(null);
            $table->dateTime('delivery_complete_date')->nullable()->default(null);
            $table->integer('delivery_complete_by')->unsigned()->nullable()->default(null);
            $table->integer('delivery_qc_inspect_status')->unsigned()->nullable()->default(null);
            $table->foreign('delivery_qc_inspect_status')->references('id')->on('qc_statuses');
            $table->string('delivery_qc_inspect_note')->nullable()->default(null);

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
           $table->foreign('galvanization_receive_by')->references('id')->on('users');
            $table->foreign('galvanization_complete_by')->references('id')->on('users');
            $table->foreign('galvanization_qc_inspect_by')->references('id')->on('users');
//            $table->foreign('painting_receive_by')->references('id')->on('users');
            $table->foreign('painting_complete_by')->references('id')->on('users');
            $table->foreign('painting_qc_inspect_by')->references('id')->on('users');
            $table->foreign('shipping_receive_by')->references('id')->on('users');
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
