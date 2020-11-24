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
        Schema::create('system_object_attachments', function (Blueprint $table) {
            $table->increments('AttachmentID');
            $table->integer('SystemObjectID');
            $table->integer('SystemObjectKey');
            $table->string('Name')->nullable()->default(null);
            $table->text('FileImage')->nullable()->default(null);
            $table->integer('System')->default(0);;
            $table->timestamps();

            $table->foreign('SystemObjectID')->references('SystemObjectID')->on('system_objects');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('system_object_attachments');
    }
}
