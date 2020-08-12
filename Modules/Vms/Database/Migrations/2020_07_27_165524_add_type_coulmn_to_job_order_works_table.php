<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTypeCoulmnToJobOrderWorksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('job_order_works', function (Blueprint $table) {
            $table->enum('type', ['vehicleJO', 'maintenanceJO', 'maintenanceMR'])->nullable()->after('job_order_id');
            $table->dropForeign(['job_order_id']);
            $table->renameColumn('job_order_id', 'type_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('job_order_works', function (Blueprint $table) {
                    DB::connection()->getDoctrineSchemaManager()->getDatabasePlatform()->registerDoctrineTypeMapping('enum', 'string');

            $table->dropColumn('type');
            $table->renameColumn('type_id', 'job_order_id');
            $table->foreign('job_order_id')->references('id')->on('vehicle_maintenance_job_orders');
        });
    }
}
