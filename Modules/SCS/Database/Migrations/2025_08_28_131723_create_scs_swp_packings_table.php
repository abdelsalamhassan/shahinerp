<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('scs_swp_packings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
            $table->string('finance_code')->nullable();
            $table->unsignedBigInteger('top_layer');
            $table->foreign('top_layer')->references('id')->on('materials')->onDelete('restrict');
            $table->unsignedBigInteger('bottom_layer');
            $table->foreign('bottom_layer')->references('id')->on('materials')->onDelete('restrict');
            $table->unsignedBigInteger('swp_type');
            $table->foreign('swp_type')->references('id')->on('materials')->onDelete('restrict')->comment('Foam');
            $table->unsignedBigInteger('swp_thk');
            $table->foreign('swp_thk')->references('id')->on('materials')->onDelete('restrict')->comment('SWP Thickness');
            $table->text('notes')->nullable();
            $table->integer('added_by')->unsigned();
            $table->foreign('added_by')->references('id')->on('users');

            $table->integer('updated_by')->unsigned()->nullable();
            $table->foreign('updated_by')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('scs_swp_packings');
    }
};
