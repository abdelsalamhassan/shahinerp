<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVehicleMaintenanceCardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicle_maintenance_cards', function (Blueprint $table) {
            $table->increments('id');
            $table->string('card_number')->unique();
            $table->date('card_date');
            $table->integer('vehicle_id')->unsigned();
            $table->integer('driver_id')->unsigned();
            $table->text('card_problem')->nullable()->default(null);
            $table->text('card_inspection_result')->nullable()->default(null);
            $table->text('request_notes')->nullable()->default(null);
            $table->text('request_attachment')->nullable()->default(null);
            $table->boolean('is_closed')->default(false);
            $table->timestamp('closed_at')->nullable()->default(null);
            $table->integer('closed_by')->unsigned()->nullable()->default(null);
            $table->integer('added_by')->unsigned();

            $table->foreign('added_by')->references('id')->on('users');
            $table->foreign('closed_by')->references('id')->on('users');
            $table->foreign('driver_id')->references('id')->on('vehicle_drivers');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');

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
        Schema::dropIfExists('vehicle_maintenance_cards');
    }
}
