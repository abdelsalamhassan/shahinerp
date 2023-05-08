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
        Schema::create('mark_parts', function (Blueprint $table) {
            $table->id();
            $table->integer('mark_id')->unsigned();
            $table->bigInteger('part_id')->unsigned();
            $table->integer('quantity');
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->foreign('mark_id')->references('id')->on('piece_marks');
            $table->foreign('part_id')->references('id')->on('building_parts');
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
        Schema::dropIfExists('mark_parts');
        Schema::enableForeignKeyConstraints();
    }
};
