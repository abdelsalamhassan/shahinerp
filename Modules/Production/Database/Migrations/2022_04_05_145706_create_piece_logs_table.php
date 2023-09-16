<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePieceLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('piece_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('loggable_id')->unsigned();
            $table->string('loggable_type');
            $table->string('action_type');
            $table->timestamp('action_date');
            $table->integer('user_id')->unsigned();
            $table->text('action_description');
            $table->text('additional_data');

            $table->foreign('user_id')->references('id')->on('users');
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
        Schema::dropIfExists('piece_logs');
        Schema::enableForeignKeyConstraints();
    }
}
