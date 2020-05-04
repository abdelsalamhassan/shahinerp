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
            $table->integer('entry_id')->unsigned();
            $table->integer('request_id')->unsigned()->nullable()->default(null);
            $table->decimal('available_secondary_quantity', 19, 4)->nullable();
            $table->decimal('available_primary_quantity', 19, 4)->nullable();
            $table->integer('allocated_by')->unsigned();
            $table->foreign('request_id')->references('id')->on('maintenance_requests');
            $table->foreign('allocated_by')->references('id')->on('users');
            $table->foreign('entry_id')->references('id')->on('maintenance_entries');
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
        Schema::dropIfExists('maintenance_allocations');
        Schema::disableForeignKeyConstraints();
    }
}
