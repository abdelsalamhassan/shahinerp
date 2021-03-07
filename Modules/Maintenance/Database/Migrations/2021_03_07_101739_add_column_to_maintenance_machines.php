<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnToMaintenanceMachines extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('maintenance_machines', function (Blueprint $table) {
            $table->enum('type',  array('Machine' ,'Tool'))->default('Machine')->after('id');
            $table->integer('factory_id')->unsigned()->nullable()->after('manufacturer_id');
            $table->foreign('factory_id')->references('id')->on('factories');
            $table->integer('area_id')->unsigned()->nullable()->after('factory_id');
            $table->foreign('area_id')->references('id')->on('areas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('maintenance_machines', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropForeign('factory_id');
            $table->dropColumn('factory_id');
            $table->dropForeign('area_id');
            $table->dropColumn('area_id');

        });
    }
}
