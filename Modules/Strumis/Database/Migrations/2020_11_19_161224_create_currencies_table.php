<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCurrenciesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('currencies', function (Blueprint $table) {
            $table->increments('CurrencyID');
            $table->string('Name')->nullable()->default(null);
            $table->string('Description')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->string('CreatedBy')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->integer('Version')->default(1);
            $table->tinyInteger('System')->nullable()->default(0);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('currencies');
    }
}
