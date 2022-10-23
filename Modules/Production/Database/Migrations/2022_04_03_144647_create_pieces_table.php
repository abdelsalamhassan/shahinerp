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
            $table->string('barcode')->unique();
            $table->integer('file_id')->unsigned()->nullable()->default(null);
            $table->integer('mark_id')->unsigned();
            $table->integer('status_id')->unsigned()->default(1);

            //   *******       preparation   *******  //
            $table->dateTime('preparation_date')->nullable()->default(null)->nullable();
            $table->integer('preparation_by')->unsigned()->nullable()->default(null);
            $table->integer('preparation_area_id')->unsigned()->nullable()->default(null);
            $table->integer('preparation_qc_status_id')->unsigned()->nullable()->default(null);
            $table->text('preparation_qc_note')->nullable()->default(null);
            $table->dateTime('preparation_qc_date')->nullable()->default(null);
            $table->integer('preparation_qc_by')->unsigned()->nullable()->default(null);

            //   *******       Fit Up   *******  //
            $table->dateTime('fit_up_date')->nullable()->default(null)->nullable();
            $table->integer('fit_up_by')->unsigned()->nullable()->default(null);
            $table->integer('fit_up_area_id')->unsigned()->nullable()->default(null);
            $table->integer('fit_up_qc_status_id')->unsigned()->nullable()->default(null);
            $table->text('fit_up_qc_note')->nullable()->default(null);
            $table->dateTime('fit_up_qc_date')->nullable()->default(null);
            $table->integer('fit_up_qc_by')->unsigned()->nullable()->default(null);

            //   *******       Welding  *******  //
            $table->dateTime('welding_date')->nullable()->default(null);
            $table->integer('welding_by')->unsigned()->nullable()->default(null);
            $table->integer('welding_area_id')->unsigned()->nullable()->default(null);
            $table->integer('welding_qc_status_id')->unsigned()->nullable()->default(null);
            $table->text('welding_qc_note')->nullable()->default(null);
            $table->dateTime('welding_qc_date')->nullable()->default(null);
            $table->integer('welding_qc_by')->unsigned()->nullable()->default(null);

            //   *******       Galvanization  *******  //
            $table->dateTime('galvanize_send_date')->nullable()->default(null);
            $table->integer('galvanize_send_by')->unsigned()->nullable()->default(null);
            $table->integer('galvanize_send_qc_status_id')->unsigned()->nullable()->default(null);
            $table->integer('galvanize_send_qc_by')->unsigned()->nullable()->default(null);
            $table->dateTime('galvanize_send_qc_date')->nullable()->default(null);
            $table->text('galvanize_send_qc_note')->nullable()->default(null);
            $table->dateTime('galvanize_receive_date')->nullable()->default(null);
            $table->integer('galvanize_receive_by')->unsigned()->nullable()->default(null);
            $table->integer('galvanize_receive_qc_status_id')->unsigned()->nullable()->default(null);
            $table->integer('galvanize_receive_qc_by')->unsigned()->nullable()->default(null);
            $table->dateTime('galvanize_receive_qc_date')->nullable()->default(null);
            $table->text('galvanize_receive_qc_note')->nullable()->default(null);

            //   *******       paint     *******  //
            $table->dateTime('paint_date')->nullable()->default(null);
            $table->integer('paint_by')->unsigned()->nullable()->default(null);
            $table->integer('paint_qc_status_id')->unsigned()->nullable()->default(null);
            $table->dateTime('paint_qc_date')->nullable()->default(null);
            $table->integer('paint_qc_by')->unsigned()->nullable()->default(null);
            $table->text('paint_qc_note')->nullable()->default(null);

            //   *******       Packing     *******  //
            $table->dateTime('packing_date')->nullable()->default(null);
            $table->integer('packing_by')->unsigned()->nullable()->default(null);
            $table->integer('packing_qc_status_id')->unsigned()->nullable()->default(null);
            $table->dateTime('packing_qc_date')->nullable()->default(null);
            $table->integer('packing_qc_by')->unsigned()->nullable()->default(null);
            $table->text('packing_qc_note')->nullable()->default(null);

            //   *******       Storing     *******  //
            $table->dateTime('storing_in_date')->nullable()->default(null);
            $table->integer('storing_in_by')->unsigned()->nullable()->default(null);
            $table->dateTime('storing_out_date')->nullable()->default(null);
            $table->integer('storing_out_by')->unsigned()->nullable()->default(null);
            $table->integer('storing_qc_status_id')->unsigned()->nullable()->default(null);
            $table->dateTime('storing_qc_date')->nullable()->default(null);
            $table->integer('storing_qc_by')->unsigned()->nullable()->default(null);
            $table->text('storing_qc_note')->nullable()->default(null);

            //   *******       Shipping     *******  //
            $table->dateTime('shipping_date')->nullable()->default(null);
            $table->integer('shipping_by')->unsigned()->nullable()->default(null);

            //   *******       Delivery  *******  //
            $table->dateTime('delivery_date')->nullable()->default(null);
            $table->integer('delivery_by')->unsigned()->nullable()->default(null);
//            $table->integer('delivery_vehicle')->unsigned()->nullable()->default(null);
//            $table->integer('delivery_driver')->unsigned()->nullable()->default(null);
//            $table->string('delivery_document')->nullable()->default(null);
//            $table->text('delivery_notes')->nullable()->default(null);
            $table->integer('delivery_qc_status_id')->unsigned()->nullable()->default(null);
            $table->dateTime('delivery_qc_date')->nullable()->default(null);
            $table->integer('delivery_qc_by')->unsigned()->nullable()->default(null);
            $table->text('delivery_qc_note')->nullable()->default(null);

            //   *******       Return     *******  //
            $table->dateTime('return_date')->nullable()->default(null);
            $table->integer('return_by')->unsigned()->nullable()->default(null);
//            $table->integer('return_vehicle')->unsigned()->nullable()->default(null);
//            $table->integer('return_driver')->unsigned()->nullable()->default(null);
//            $table->string('return_document')->nullable()->default(null);
//            $table->text('return_notes')->nullable()->default(null);
            $table->integer('return_qc_status_id')->unsigned()->nullable()->default(null);
            $table->dateTime('return_qc_date')->nullable()->default(null);
            $table->integer('return_qc_by')->unsigned()->nullable()->default(null);
            $table->text('return_qc_note')->nullable()->default(null);

            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->integer('deleted_by')->unsigned()->nullable()->default(null);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('file_id')->references('id')->on('tekla_files');
            $table->foreign('mark_id')->references('id')->on('piece_marks');
            $table->foreign('status_id')->references('id')->on('statuses');
            $table->foreign('fit_up_by')->references('id')->on('users');
            $table->foreign('fit_up_area_id')->references('id')->on('areas');
            $table->foreign('fit_up_qc_status_id')->references('id')->on('qc_statuses');
            $table->foreign('fit_up_qc_by')->references('id')->on('users');

            $table->foreign('welding_by')->references('id')->on('users');
            $table->foreign('welding_area_id')->references('id')->on('areas');
            $table->foreign('welding_qc_status_id')->references('id')->on('qc_statuses');
            $table->foreign('welding_qc_by')->references('id')->on('users');

            $table->foreign('galvanize_send_by')->references('id')->on('users');
            $table->foreign('galvanize_send_qc_status_id')->references('id')->on('qc_statuses');
            $table->foreign('galvanize_send_qc_by')->references('id')->on('users');
            $table->foreign('galvanize_receive_by')->references('id')->on('users');
            $table->foreign('galvanize_receive_qc_status_id')->references('id')->on('qc_statuses');
            $table->foreign('galvanize_receive_qc_by')->references('id')->on('users');

            $table->foreign('paint_by')->references('id')->on('users');
            $table->foreign('paint_qc_status_id')->references('id')->on('qc_statuses');
            $table->foreign('paint_qc_by')->references('id')->on('users');

            $table->foreign('packing_by')->references('id')->on('users');
            $table->foreign('packing_qc_status_id')->references('id')->on('qc_statuses');
            $table->foreign('packing_qc_by')->references('id')->on('users');

            $table->foreign('storing_in_by')->references('id')->on('users');
            $table->foreign('storing_out_by')->references('id')->on('users');
            $table->foreign('storing_qc_status_id')->references('id')->on('qc_statuses');
            $table->foreign('storing_qc_by')->references('id')->on('users');

            $table->foreign('shipping_by')->references('id')->on('users');
            $table->foreign('delivery_by')->references('id')->on('users');
//            $table->foreign('delivery_vehicle')->references('id')->on('vehicles');
            $table->foreign('delivery_qc_status_id')->references('id')->on('qc_statuses');
            $table->foreign('delivery_qc_by')->references('id')->on('users');
            $table->foreign('return_by')->references('id')->on('users');
//            $table->foreign('return_vehicle')->references('id')->on('vehicles');
            $table->foreign('return_qc_status_id')->references('id')->on('qc_statuses');
            $table->foreign('return_qc_by')->references('id')->on('users');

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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('pieces');
        Schema::enableForeignKeyConstraints();
    }
}
