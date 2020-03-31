<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceQuantitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_quantities', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('entry_id')->unsigned();
            $table->integer('item_id')->unsigned();

            $table->decimal('available_primary_quantity',19,4);
            $table->decimal('available_primary_price',19,4);
            $table->decimal('available_secondary_quantity',19,4);
            $table->decimal('available_secondary_price',19,4);

            $table->foreign('entry_id')->references('id')->on('maintenance_entries');
            $table->foreign('item_id')->references('id')->on('maintenance_items');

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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('maintenance_quantities');
        Schema::enableForeignKeyConstraints();
    }
}
