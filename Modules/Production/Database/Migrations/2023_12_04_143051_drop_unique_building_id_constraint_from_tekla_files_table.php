<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::disableForeignKeyConstraints();
        Schema::table('tekla_files', function (Blueprint $table) {
            $table->dropForeign('tekla_files_building_id_foreign');
            $table->dropUnique('tekla_files_building_id_unique');
            $table->foreign('building_id')->references('id')->on('buildings');
        });
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tekla_files', function (Blueprint $table) {
            $table->unique('building_id','tekla_files_building_id_unique');
        });
    }
};
