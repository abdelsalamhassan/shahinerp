<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceSuppliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_suppliers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('supplier_name_ar');
            $table->string('supplier_name_en');
            $table->string('supplier_address');
            $table->string('supplier_phone');
            $table->string('supplier_website');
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
        Schema::dropIfExists('maintenance_suppliers');
    }
}
