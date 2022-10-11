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

        Schema::create('packing_pieces', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('packing_id')->unsigned();
            $table->integer('piece_id')->unsigned();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('packing_id')->references('id')->on('packings');
            $table->foreign('piece_id')->references('id')->on('pieces');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('packing_pieces');
    }
};
