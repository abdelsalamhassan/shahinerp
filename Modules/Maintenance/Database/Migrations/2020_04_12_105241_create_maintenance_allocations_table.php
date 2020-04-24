<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceAllocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_allocations', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('allocation_id')->unsigned()->nullable()->default(null);
            $table->foreign('allocation_id')->references('id')->on('maintenance_allocations');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('maintenance_allocations');
    }
}
