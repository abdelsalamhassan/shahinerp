<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBusinessCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('business_customers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('customer_id')->unsigned();
            $table->string('cr_number')->comment('Commercial registration number');
            $table->string('vat_no')->nullable()->default(null)->comment('Value added tax number');
            $table->string('group_vat_no')->comment('Value added tax number for group')->nullable()->default(null);
            $table->string('contact_person_name')->nullable()->default(null);
            $table->string('contact_person_job')->nullable()->default(null);
            $table->string('contact_person_phone')->nullable()->default(null);
            $table->string('contact_person_email')->nullable()->default(null);

            $table->foreign('customer_id')->references('id')->on('customers');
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
        Schema::dropIfExists('business_customers');
        Schema::enableForeignKeyConstraints();
    }
}
