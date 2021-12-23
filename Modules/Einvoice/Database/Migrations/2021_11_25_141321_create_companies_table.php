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
            $table->string('code')->unique();
            $table->string('name_ar')->unique();
            $table->string('name_en')->unique();
            $table->string('cr_number')->comment('Commercial registration number');
            $table->string('vat_no')->nullable()->default(null)->comment('Value added tax number');
            $table->string('group_vat_no')->nullable()->default(null)->comment('Value added tax number for group');
            $table->string('phone_number')->nullable()->default(null);
            $table->string('fax_number')->nullable()->default(null);
            $table->string('email')->nullable()->default(null);;
            $table->string('website')->nullable()->default(null);;
            $table->string('logo')->nullable()->default(null);
            $table->string('full_logo')->nullable()->default(null);
            $table->string('watermark')->nullable()->default(null);
            $table->string('invoice_template')->nullable()->default(null);
            $table->integer('invoice_serial_start')->default(1);
            $table->integer('notice_serial_start')->default(1);
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->unsigned()->nullable()->default(null);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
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
