<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSystemObjectAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('SystemObjectAttachment', function (Blueprint $table) {
            $table->increments('AttachmentID');
            $table->integer('SystemObjectID')->unsigned();
            $table->integer('SystemObjectKey');
            $table->string('Name')->nullable()->default(null);
            $table->text('FileImage')->nullable()->default(null);
            $table->integer('System')->default(0);
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->string('CreatedBy')->nullable()->default(null);
            $table->softDeletes();

            $table->foreign('SystemObjectID')->references('SystemObjectID')->on('SystemObject');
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
        Schema::dropIfExists('SystemObjectAttachment');
        Schema::enableForeignKeyConstraints();
    }
}
