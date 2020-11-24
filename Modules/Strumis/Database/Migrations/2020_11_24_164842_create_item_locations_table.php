<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateItemLocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ItemLocation', function (Blueprint $table) {
            $table->increments('ItemLocationID');
            $table->string('Name');
            $table->string('Description')->nullable()->default(null);
            $table->integer('ItemLocationTypeID')->default(1);
            $table->tinyInteger('ShowinOrdering')->default(1);
            $table->string('CreatedBy')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->integer('Version')->default(1);
            $table->tinyInteger('System')->default(0);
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('ItemLocation');
        Schema::enableForeignKeyConstraints();
    }
}
