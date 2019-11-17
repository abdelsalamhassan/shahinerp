<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKitchenSuppliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kitchen_suppliers', function (Blueprint $table) {
            $table->increments('id');

            $table->string('supplier_name_ar')->unique();
            $table->string('supplier_name_en')->unique();
            $table->string('supplier_address')->nullable()->default(null);
            $table->string('supplier_phone')->nullable()->default(null);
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('kitchen_suppliers');
        Schema::enableForeignKeyConstraints();
    }
}
