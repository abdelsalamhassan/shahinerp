<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTeklaRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tekla_records', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('revision')->unsigned()->default(0);
            $table->integer('file_id')->unsigned()->nullable()->default(null);
            $table->string('name');
            $table->string('quantity');
            $table->string('profile_name');
            $table->string('profile_size');
            $table->string('length');
            $table->string('area');
            $table->string('weight');

            $table->timestamps();


            $table->foreign('file_id')->references('id')->on('tekla_files');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tekla_records');
    }
}
