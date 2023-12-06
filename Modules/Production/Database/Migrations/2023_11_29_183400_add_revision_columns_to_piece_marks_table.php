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
        Schema::table('piece_marks', function (Blueprint $table) {
            $table->integer('revision')->unsigned()->default(0)->after('is_painted');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('piece_marks', function (Blueprint $table) {
            $table->dropColumn('revision');
        });
    }
};
