<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenancePurchaceRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_purchace_requests', function (Blueprint $table) {
            $table->increments('id');
            $table->string('request_number')->unique();
            $table->date('request_date');
            $table->text('request_notes')->nullable();
            $table->text('request_attachment')->nullable();

            $table->boolean('is_saved')->default(false);
            $table->integer('saved_by')->unsigned()->nullable();
            $table->timestamp('saved_at')->nullable();

            $table->boolean('is_approved')->nullable();
            $table->integer('approved_by')->unsigned()->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->integer('added_by')->unsigned();
            $table->integer('maintenance_request_id')->unsigned()->nullable();

            $table->foreign('added_by')->references('id')->on('users');
            $table->foreign('saved_by')->references('id')->on('users');
            $table->foreign('approved_by')->references('id')->on('users');
            $table->foreign('maintenance_request_id')->references('id')->on('maintenance_requests');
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
        Schema::dropIfExists('maintenance_purchace_requests');
        Schema::enableForeignKeyConstraints();
    }
}
