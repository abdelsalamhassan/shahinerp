<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('piece_parts', function (Blueprint $table) {
            $table->id();
            $table->integer('piece_id')->unsigned();
            $table->bigInteger('part_id')->unsigned();
            $table->bigInteger('prepared_part_id')->unsigned();
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('prepared_part_id')->references('id')->on('prepared_parts');
            $table->foreign('piece_id')->references('id')->on('pieces');
            $table->foreign('part_id')->references('id')->on('building_parts');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('piece_parts');
    }
};
