<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVehiclesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->increments('id');
//            $table->integer('vehicle_classification_id')->unsigned();//already included in vehicle type
            $table->integer('vehicle_type_id')->unsigned();
            $table->integer('vehicle_trademark_id')->unsigned();
            $table->integer('vehicle_model_id')->unsigned();
            $table->integer('vehicle_color_id')->unsigned();
            $table->year('vehicle_manufacturing_year')->nullable()->default(null);
//            $table->string('vehicle_description');
            /*
             * This Area For Unknown Icons After Description
             * */

            //Plate No.
            $table->string('vehicle_plate_char_ar',8);
            $table->string('vehicle_plate_no_ar',4);
            $table->string('vehicle_plate_char_en',3);
            $table->string('vehicle_plate_no_en',4);
            $table->string('vehicle_GPS_serial')->unique()->nullable()->default(null);
            $table->integer('vehicle_driver_id')->unsigned()->nullable()->default(null);
            $table->integer('vehicle_service_location_id')->unsigned()->nullable()->default(null);
            $table->integer('vehicle_insurance_policy_id')->unsigned()->nullable()->default(null);
            $table->integer('vehicle_insurance_type_id')->unsigned()->nullable()->default(null);

            $table->boolean('vehicle_working_status')->default(true);//on or off
            $table->integer('vehicle_status_id')->unsigned()->nullable()->default(null);//full vehicle status

            $table->integer('vehicle_owner_id')->unsigned()->nullable()->default(null);
            $table->integer('vehicle_ownership_status_id')->unsigned()->nullable()->default(null);

            $table->string('vehicle_chassis_number')->unique()->nullable()->default(null);
            $table->string('vehicle_engine_number')->unique()->nullable()->default(null); //motor serial no.
            $table->string('vehicle_gear_number')->unique()->nullable()->default(null);

            $table->integer('vehicle_weight')->unsigned()->nullable()->default(null);//رقم الإستمارة
//            $table->string('vehicle_license_number')->unique()->nullable();//رقم الإستمارة
            $table->string('vehicle_serial_number')->unique()->nullable()->default(null);//رقم الإستمارة التسلسلى
            $table->date('vehicle_license_end_date')->nullable()->default(null);


            $table->date('vehicle_periodic_inspection_end_date')->nullable()->default(null);
            $table->date('vehicle_balance_card_start_date')->nullable()->default(null);
            $table->date('vehicle_balance_card_end_date')->nullable()->default(null);
            $table->double('vehicle_current_price',12,2)->nullable()->default(null);
            $table->text('vehicle_notes')->nullable()->default(null);
            $table->boolean('is_external_vehicle')->default(false);

            $table->integer('vehicle_added_by')->unsigned();
//            $table->integer('vehicle_updated_by')->unsigned();
            $table->unique(['vehicle_plate_char_ar','vehicle_plate_no_ar']);
            $table->unique(['vehicle_plate_char_en','vehicle_plate_no_en']);
//            $table->foreign('vehicle_classification_id')->references('id')->on('vehicle_classifications');
            $table->foreign('vehicle_type_id')->references('id')->on('vehicle_types');
            $table->foreign('vehicle_trademark_id')->references('id')->on('vehicle_trademarks');
            $table->foreign('vehicle_model_id')->references('id')->on('vehicle_models');
            $table->foreign('vehicle_color_id')->references('id')->on('vehicle_colors');
            $table->foreign('vehicle_driver_id')->references('id')->on('vehicle_drivers');

            $table->foreign('vehicle_service_location_id')->references('id')->on('vehicle_service_locations');
            $table->foreign('vehicle_insurance_policy_id')->references('id')->on('vehicle_insurance_policies');
            $table->foreign('vehicle_insurance_type_id')->references('id')->on('vehicle_insurance_types');
            $table->foreign('vehicle_status_id')->references('id')->on('vehicle_statuses');
            $table->foreign('vehicle_owner_id')->references('id')->on('vehicle_owners');
            $table->foreign('vehicle_ownership_status_id')->references('id')->on('vehicle_ownership_statuses');
            $table->foreign('vehicle_added_by')->references('id')->on('users');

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
        Schema::dropIfExists('vehicles');
        Schema::enableForeignKeyConstraints();
    }
}
