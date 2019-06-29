<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVehicleInsurancePoliciesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicle_insurance_policies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('policy_number')->unique();
            $table->date('start_date');
            $table->date('expiry_date');
            $table->integer('insurance_company_id')->unsigned();
            $table->foreign('insurance_company_id')->references('id')->on('vehicle_insurance_companies');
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
        Schema::dropIfExists('vehicle_insurance_policies');
    }
}
