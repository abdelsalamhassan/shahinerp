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
            $table->integer('building_id')->unsigned();
            $table->integer('profile_name_id')->unsigned();
            $table->integer('profile_size_id')->unsigned();
            $table->integer('length_id')->unsigned();
            $table->string('name');
            $table->decimal('area', 10,2)->comment('Piece Area In Square Meter');
            $table->decimal('weight', 10,2)->comment('Piece Weight In Kilogram');
            $table->boolean('is_fitup')->nullable()->default(null);
            $table->boolean('is_galvanized')->nullable()->default(null);
            $table->boolean('is_preGalvanized')->nullable()->default(null);
            $table->boolean('is_painted')->nullable()->default(null);
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->foreign('building_id')->references('id')->on('buildings');
            $table->foreign('length_id')->references('id')->on('lengths');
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('piece_marks');
        Schema::enableForeignKeyConstraints();
    }
}
