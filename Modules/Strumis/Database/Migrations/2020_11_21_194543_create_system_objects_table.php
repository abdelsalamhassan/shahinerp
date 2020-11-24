<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSystemObjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('system_objects', function (Blueprint $table) {
            $table->increments('SystemObjectID');


            $table->string('Name');
            $table->tinyInteger('Active')->nullable()->default(null);
            $table->string('MenuName')->nullable()->default(null);
            $table->string('SearchFormName')->nullable()->default(null);
            $table->string('DialogFormName')->nullable()->default(null);
            $table->integer('Searchable')->default(1);
            $table->integer('Sort')->nullable()->default(null);
            $table->tinyInteger('System')->default(1);
            $table->tinyInteger('IsNavigationFormTask')->default(0);
            $table->tinyInteger('IsNavigationFormSearch')->default(0);
            $table->string('NavigationFormCaption')->nullable()->default(null);
            $table->integer('ParentSystemObjectID')->nullable()->default(null);
            $table->tinyInteger('NotificationOnInsert')->default(0);
            $table->tinyInteger('NotificationOnUpdate')->default(0);
            $table->tinyInteger('NotificationOnDelete')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('system_objects');
    }
}
