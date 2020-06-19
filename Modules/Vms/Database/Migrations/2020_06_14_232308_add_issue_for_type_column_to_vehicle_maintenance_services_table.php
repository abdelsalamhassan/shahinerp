<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIssueForTypeColumnToVehicleMaintenanceServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vehicle_maintenance_services', function (Blueprint $table) {

//            Schema::disableForeignKeyConstraints();
            $table->string('is_for_type')->after('vehicle_id');
            $table->dropForeign(['vehicle_id']);
            $table->renameColumn('vehicle_id', 'is_for_id');
//            Schema::enableForeignKeyConstraints();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vehicle_maintenance_services', function (Blueprint $table) {
            $table->renameColumn('is_for_id', 'vehicle_id');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->dropColumn('is_for_type');
        });
    }
}
