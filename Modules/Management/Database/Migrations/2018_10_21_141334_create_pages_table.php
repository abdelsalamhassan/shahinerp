<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pages', function (Blueprint $table) {
			$table->increments('id');
			$table->string('page_name')->unique();
			$table->integer('unit_id')->unsigned();
			$table->integer('added_by')->unsigned();
			$table->integer('updated_by')->unsigned();
			$table->timestamps();
			$table->integer('deleted_by')->unsigned();
			$table->softDeletes();

			$table->foreign('added_by')->references('id')->on('users');
			$table->foreign('updated_by')->references('id')->on('users');
			$table->foreign('deleted_by')->references('id')->on('users');
			$table->foreign('unit_id')->references('id')->on('units');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pages');
    }
}
