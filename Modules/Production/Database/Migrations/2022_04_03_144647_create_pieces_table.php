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

            $table->integer('revision')->unsigned()->default(0);
            $table->string('barcode');
            $table->integer('file_id')->unsigned()->nullable()->default(null);
            $table->integer('mark_id')->unsigned();
            $table->integer('status_id')->unsigned()->default(1);

            //   *******       Fit Up   *******  //
            $table->dateTime('fit_up_complete_date')->nullable()->default(null)->nullable();
            $table->integer('fit_up_complete_by')->unsigned()->nullable()->default(null);
            $table->integer('fit_up_area_id')->unsigned()->nullable()->default(null);
            $table->integer('fit_up_qc_status')->unsigned()->nullable()->default(null);
            $table->text('fit_up_qc_note')->nullable()->default(null);
            $table->dateTime('fit_up_qc_date')->nullable()->default(null);
            $table->integer('fit_up_qc_by')->unsigned()->nullable()->default(null);

            //   *******       Welding  *******  //
            $table->dateTime('welding_complete_date')->nullable()->default(null);
            $table->integer('welding_complete_by')->unsigned()->nullable()->default(null);
            $table->integer('welding_area_id')->unsigned()->nullable()->default(null);
            $table->integer('welding_qc_status')->unsigned()->nullable()->default(null);
            $table->text('welding_qc_note')->nullable()->default(null);
            $table->dateTime('welding_qc_date')->nullable()->default(null);
            $table->integer('welding_qc_by')->unsigned()->nullable()->default(null);

            //   *******       Galvanization  *******  //
            $table->boolean('is_galvanization_required')->nullable()->default(null);
            $table->dateTime('galvanization_shipping_date')->nullable()->default(null);
            $table->integer('galvanization_shipping_by')->unsigned()->nullable()->default(null);
            $table->integer('galvanization_shipping_qc_status')->unsigned()->nullable()->default(null);
            $table->text('galvanization_shipping_qc_note')->nullable()->default(null);
            $table->dateTime('galvanization_receive_date')->nullable()->default(null);
            $table->integer('galvanization_receive_by')->unsigned()->nullable()->default(null);
            $table->integer('galvanization_receive_qc_status')->unsigned()->nullable()->default(null);
            $table->text('galvanization_receive_qc_note')->nullable()->default(null);

            //   *******       Painting     *******  //
            $table->boolean('is_painting_required')->nullable()->default(null);
            $table->dateTime('painting_complete_date')->nullable()->default(null);
            $table->integer('painting_complete_by')->unsigned()->nullable()->default(null);
            $table->integer('painting_qc_status')->unsigned()->nullable()->default(null);
            $table->text('painting_qc_note')->nullable()->default(null);
            $table->dateTime('painting_qc_date')->nullable()->default(null);
            $table->integer('painting_qc_by')->unsigned()->nullable()->default(null);

            //   *******       Shipping     *******  //
            $table->integer('shipping_receive_by')->unsigned()->nullable()->default(null);
            $table->dateTime('shipping_receive_date')->nullable()->default(null);

            //   *******       Delivery  *******  //
            $table->dateTime('delivery_complete_date')->nullable()->default(null);
            $table->integer('delivery_complete_by')->unsigned()->nullable()->default(null);
            $table->integer('delivery_vehicle')->unsigned()->nullable()->default(null);
            $table->integer('delivery_driver')->unsigned()->nullable()->default(null);
            $table->integer('delivery_qc_status')->unsigned()->nullable()->default(null);
            $table->integer('delivery_qc_status_by')->unsigned()->nullable()->default(null);
            $table->text('delivery_qc_note')->nullable()->default(null);

            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->integer('deleted_by')->unsigned()->nullable()->default(null);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('file_id')->references('id')->on('tekla_files');
            $table->foreign('mark_id')->references('id')->on('piece_marks');
            $table->foreign('status_id')->references('id')->on('statuses');
            $table->foreign('fit_up_complete_by')->references('id')->on('users');
            $table->foreign('fit_up_area_id')->references('id')->on('areas');
            $table->foreign('fit_up_qc_status')->references('id')->on('qc_statuses');
            $table->foreign('fit_up_qc_by')->references('id')->on('users');
            $table->foreign('welding_complete_by')->references('id')->on('users');
            $table->foreign('welding_area_id')->references('id')->on('areas');
            $table->foreign('welding_qc_status')->references('id')->on('qc_statuses');
            $table->foreign('welding_qc_by')->references('id')->on('users');
            $table->foreign('galvanization_shipping_by')->references('id')->on('users');
            $table->foreign('galvanization_shipping_qc_status')->references('id')->on('qc_statuses');
            $table->foreign('galvanization_receive_by')->references('id')->on('users');
            $table->foreign('galvanization_receive_qc_status')->references('id')->on('qc_statuses');
            $table->foreign('painting_complete_by')->references('id')->on('users');
            $table->foreign('painting_qc_status')->references('id')->on('qc_statuses');
            $table->foreign('painting_qc_by')->references('id')->on('users');
            $table->foreign('shipping_receive_by')->references('id')->on('users');
            $table->foreign('delivery_complete_by')->references('id')->on('users');
            $table->foreign('delivery_vehicle')->references('id')->on('vehicles');
            $table->foreign('delivery_qc_status')->references('id')->on('qc_statuses');
            $table->foreign('delivery_qc_status_by')->references('id')->on('users');

            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->foreign('deleted_by')->references('id')->on('users');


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
