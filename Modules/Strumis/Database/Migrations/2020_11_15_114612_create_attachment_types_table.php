<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAttachmentTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('attachment_types', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('SystemObjectID');
            $table->string('Name')->nullable();
            $table->boolean('Active')->nullable();
            $table->string('MenuName')->nullable();
            $table->string('SearchFormName')->nullable();
            $table->string('DialogFormName')->nullable();
            $table->integer('Searchable')->nullable();
            $table->integer('Sort')->nullable();
            $table->integer('System')->nullable();
            $table->integer('IsNavigationFormTask')->nullable();
            $table->integer('IsNavigationFormSearch')->nullable();
            $table->integer('NavigationFormCaption')->nullable();
            $table->integer('ParentSystemObjectID')->nullable();
            $table->integer('NotificationOnInsert')->nullable();
            $table->integer('NotificationOnUpdate')->nullable();
            $table->integer('NotificationOnDelete')->nullable();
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
        Schema::dropIfExists('attachment_types');
    }

   
}
