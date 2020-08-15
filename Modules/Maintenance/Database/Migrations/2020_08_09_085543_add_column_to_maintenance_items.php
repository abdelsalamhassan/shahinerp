<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnToMaintenanceItems extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('maintenance_items', function (Blueprint $table) {
            $table->integer('minimum_quantity')->nullable();
            $table->integer('maximum_quantity')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('maintenance_items', function (Blueprint $table) {
            $table->dropColumn('minimum_quantity');
            $table->dropColumn('maximum_quantity');
        });
    }
}
