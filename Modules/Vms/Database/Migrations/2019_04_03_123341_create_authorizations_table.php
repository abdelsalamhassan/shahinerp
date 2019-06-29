<?php

use function GuzzleHttp\default_ca_bundle;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAuthorizationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('authorizations', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('vehicle_id')->unsigned();
            $table->integer('driver_id')->unsigned();
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_international');
            $table->text('notes')->nullable()->default(null);
            $table->boolean('is_cancelled')->default(false);
            $table->integer('cancelled_by')->unsigned()->nullable()->default(null);
            $table->timestamp('cancelled_at')->nullable()->default(null);
            $table->integer('added_by')->unsigned();
            $table->softDeletes();

            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->foreign('driver_id')->references('id')->on('vehicle_drivers');
            $table->foreign('cancelled_by')->references('id')->on('users');
            $table->foreign('added_by')->references('id')->on('users');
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
        Schema::dropIfExists('authorizations');
    }
}
