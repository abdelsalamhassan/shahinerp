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
        Schema::create('SystemObject', function (Blueprint $table) {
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
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->string('CreatedBy')->nullable()->default(null);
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('SystemObject');
        Schema::enableForeignKeyConstraints();
    }
}
