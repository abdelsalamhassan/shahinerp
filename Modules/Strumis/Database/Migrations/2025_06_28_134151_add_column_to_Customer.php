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
        Schema::table('Customer', function (Blueprint $table) {
            $table->string('cr_number')->comment('Commercial registration number')->nullable()->after('email');
            $table->string('vat_no')->nullable()->default(null)->comment('Value added tax number')->after('cr_number');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Customer', function (Blueprint $table) {
            $table->dropColumn('cr_number');
            $table->dropColumn('vat_no');
        });
    }
};
