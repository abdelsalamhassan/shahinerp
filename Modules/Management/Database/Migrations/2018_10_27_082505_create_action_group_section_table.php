<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateActionGroupSectionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('action_group_section', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('group_id')->unsigned();
            $table->integer('section_id')->unsigned();
            $table->integer('action_id')->unsigned();
            $table->foreign('group_id')->references('id')->on('groups');
            $table->foreign('section_id')->references('id')->on('sections');
            $table->foreign('action_id')->references('id')->on('actions');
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
        Schema::dropIfExists('action_group_section');
    }
}
