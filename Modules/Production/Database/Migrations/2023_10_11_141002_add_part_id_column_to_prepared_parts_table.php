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
        Schema::table('prepared_parts', function (Blueprint $table) {
            $table->bigInteger('part_id')->unsigned()->after('job_id');
            $table->foreign('part_id')->references('id')->on('building_parts');
            $table->dropConstrainedForeignId('profile_size_id');
            $table->dropConstrainedForeignId('grade_id');
            $table->dropConstrainedForeignId('length_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('prepared_parts', function (Blueprint $table) {
            $table->integer('profile_size_id')->unsigned();
            $table->integer('length_id')->unsigned();
            $table->bigInteger('grade_id')->unsigned();
            $table->foreign('profile_size_id')->references('id')->on('profile_sizes');
            $table->foreign('grade_id')->references('id')->on('grades');
            $table->foreign('length_id')->references('id')->on('lengths');
            $table->dropConstrainedForeignId('part_id');
        });
    }
};
