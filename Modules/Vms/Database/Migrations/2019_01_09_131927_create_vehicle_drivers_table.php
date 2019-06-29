<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVehicleDriversTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicle_drivers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('employee_id',20)->unique();
            $table->string('employee_name_ar');
            $table->string('employee_name_en')->nullable()->default(null);
            $table->string('employee_identity')->nullable()->default(null);
            $table->string('employee_mobile_number',10)->nullable()->default(null);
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
        Schema::dropIfExists('vehicle_drivers');
        Schema::enableForeignKeyConstraints();
    }
}
