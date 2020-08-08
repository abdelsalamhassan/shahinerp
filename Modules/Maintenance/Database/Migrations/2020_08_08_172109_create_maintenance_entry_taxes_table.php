<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceEntryTaxesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('maintenance_entry_taxes', function (Blueprint $table) {
            $table->increments('id');
            $table->bigInteger('tax_id')->unsigned()->nullable();
            $table->foreign('tax_id')->references('id')->on('taxes'); //taxes foreign key
            $table->integer('entry_id')->unsigned()->nullable();
            $table->foreign('entry_id')->references('id')->on('maintenance_entries'); //entries foreign key
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('maintenance_entry_taxes');
        Schema::enableForeignKeyConstraints();
    }
}
