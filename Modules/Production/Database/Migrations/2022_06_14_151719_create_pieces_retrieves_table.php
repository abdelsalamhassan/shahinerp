<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePiecesRetrievesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pieces_retrieves', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('job_id')->unsigned();
            $table->integer('piece_id')->unsigned();
            $table->integer('retrieve_id')->unsigned();
            $table->integer('deliver_id')->unsigned();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('piece_id')->references('id')->on('pieces');
            $table->foreign('retrieve_id')->references('id')->on('retrieves');
//            $table->foreign('deliver_id')->references('id')->on('delivers');
            $table->unique(['piece_id','retrieve_id']);




        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pieces_retrieves');
    }
}
