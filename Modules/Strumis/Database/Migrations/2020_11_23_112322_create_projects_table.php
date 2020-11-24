<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->increments('ProjectID');
            $table->string('Name');
            $table->string('Description')->nullable()->default(null);
            $table->string('CreatedBy')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->integer('Version')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('projects');
    }
}
