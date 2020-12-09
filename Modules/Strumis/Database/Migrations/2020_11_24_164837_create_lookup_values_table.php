<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLookupValuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('LookupValue', function (Blueprint $table) {
            $table->increments('LookupValueID');
            $table->integer('LookupValueKey')->nullable()->default(null);
            $table->integer('LookupID')->default(0)->unsigned();
            $table->string('Name');
            $table->tinyInteger('Default')->default(0);
            $table->tinyInteger('System')->nullable()->default(0);
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->string('CreatedBy')->nullable()->default(null);
            $table->softDeletes();

            $table->foreign('LookupID')->references('LookupID')->on('Lookup');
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
        Schema::dropIfExists('LookupValue');
        Schema::enableForeignKeyConstraints();
    }
}
