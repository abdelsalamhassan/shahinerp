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
        Schema::table('vehicle_insurance_companies', function (Blueprint $table) {
            $table->integer('updated_by')->nullable()->default(null)->unsigned()->after('created_at');
            $table->foreign('updated_by')->references('id')->on('users');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vehicle_insurance_companies', function (Blueprint $table) {
            Schema::disableForeignKeyConstraints();
            $table->dropForeign('updated_by');
            $table->dropColumn('updated_by');
            Schema::enableForeignKeyConstraints();

        });
    }
};
