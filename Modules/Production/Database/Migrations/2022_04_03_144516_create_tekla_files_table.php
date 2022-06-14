<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTeklaFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tekla_files', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('revision')->unsigned()->default(0);
            $table->integer('building_id')->unsigned()->unique();
            $table->string('original_file_name');
            $table->text('file_path');
            $table->text('notes')->nullable()->default(null);
            $table->boolean('is_imported')->default(false);
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->foreign('building_id')->references('id')->on('buildings');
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
        Schema::dropIfExists('tekla_files');
        Schema::enableForeignKeyConstraints();
    }
}
