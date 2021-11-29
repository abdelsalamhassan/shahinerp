<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code');
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('cr_number')->comment('Commercial registration number');
            $table->string('vat_no')->comment('Value added tax number');
            $table->string('phone_number')->nullable()->default(null);
            $table->string('fax_number')->nullable()->default(null);
            $table->string('email');
            $table->string('website');
            $table->string('logo')->nullable()->default(null);
            $table->string('full_logo')->nullable()->default(null);
            $table->string('invoice_template')->nullable()->default(null);
            $table->integer('invoice_serial_start')->default(1);
            $table->integer('invoice_user')->unsigned();
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->softDeletes();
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('companies');
        Schema::enableForeignKeyConstraints();
    }
}
