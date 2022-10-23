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
        Schema::create('storings', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('packing_id')->unsigned();
            $table->text('storing_note')->nullable();
            $table->integer('created_by')->unsigned();

            $table->foreign('packing_id')->references('id')->on('packings');
            $table->foreign('created_by')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('storings');
    }
};
