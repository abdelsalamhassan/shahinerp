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
        Schema::create('building_parts', function (Blueprint $table) {
            $table->id();
            $table->integer('building_id')->unsigned();
            $table->bigInteger('part_file_id')->unsigned()->nullable();
            $table->integer('profile_size_id')->unsigned();
            $table->bigInteger('grade_id')->unsigned();
            $table->integer('length_id')->unsigned();
            $table->string('name');
            $table->decimal('weight', 10,2)->comment('Part Weight In Kilogram');

            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->timestamps();
            $table->softDeletes();



            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->foreign('building_id')->references('id')->on('buildings');
            $table->foreign('part_file_id')->references('id')->on('part_list_files');
            $table->foreign('profile_size_id')->references('id')->on('profile_sizes');
            $table->foreign('grade_id')->references('id')->on('grades');
            $table->foreign('length_id')->references('id')->on('lengths');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('building_parts');
        Schema::enableForeignKeyConstraints();
    }
};
