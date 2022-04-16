<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePieceMarksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('piece_marks', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('tekla_file_id')->unsigned();
            $table->boolean('is_confirmed')->default(false);
            $table->integer('building_id')->unsigned();
            $table->integer('profile_name_id')->unsigned();
            $table->integer('profile_size_id')->unsigned();
            $table->string('name');
            $table->integer('length')->comment('Piece Length In Millimeter');
            $table->decimal('area', 10,2)->comment('Piece Area In Square Meter');
            $table->decimal('weight', 10,2)->comment('Piece Weight In Kilogram');
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->foreign('building_id')->references('id')->on('buildings');
            $table->foreign('tekla_file_id')->references('id')->on('tekla_files');
            $table->unique(['building_id','name']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('piece_marks');
    }
}
