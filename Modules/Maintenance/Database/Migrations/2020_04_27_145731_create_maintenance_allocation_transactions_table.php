<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceAllocationTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('maintenance_allocation_transactions', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('allocation_id')->unsigned();
            $table->integer('deallocate_by')->unsigned();
            $table->decimal('available_secondary_quantity', 19, 4)->nullable();
            $table->decimal('available_primary_quantity', 19, 4)->nullable();
            $table->foreign('deallocate_by')->references('id')->on('users');
            $table->foreign('allocation_id')->references('id')->on('maintenance_allocations');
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
        Schema::dropIfExists('maintenance_allocation_transactions');
        Schema::disableForeignKeyConstraints();
    }
}
