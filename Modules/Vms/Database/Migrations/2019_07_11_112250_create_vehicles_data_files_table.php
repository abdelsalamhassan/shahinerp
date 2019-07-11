<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVehiclesDataFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicles_data_files', function (Blueprint $table) {
            $table->increments('id');
            $table->string('original_file_name');
            $table->string('vehicles_data_file_type');
            $table->text('vehicles_data_file');
            $table->text('vehicles_data_notes')->nullable()->default(null);
            $table->boolean('is_processed')->default(false);
            $table->integer('added_by')->unsigned();

            $table->foreign('added_by')->references('id')->on('users');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vehicles_data_files');
    }
}
