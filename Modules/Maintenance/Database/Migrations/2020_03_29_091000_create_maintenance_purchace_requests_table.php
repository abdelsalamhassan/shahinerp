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
            $table->integer('type_id')->nullable();
            $table->enum('type', ['maintenanceRequest', 'maintenancejobOrder'])->nullable();
            $table->boolean('is_saved')->default(false);
            $table->integer('saved_by')->unsigned()->nullable();
            $table->timestamp('saved_at')->nullable();
            $table->integer('added_by')->unsigned();
            $table->boolean('is_approved')->nullable();
            $table->integer('approved_by')->unsigned()->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->boolean('is_stores_approved')->nullable();
            $table->integer('stores_approved_by')->unsigned()->nullable();
            $table->timestamp('stores_approved_at')->nullable();
            $table->boolean('is_purchases_approved')->nullable();
            $table->integer('purchases_approved_by')->unsigned()->nullable();
            $table->timestamp('purchases_approved_at')->nullable();
            $table->boolean('is_finance_approved')->nullable();
            $table->integer('finance_approved_by')->unsigned()->nullable();
            $table->timestamp('finance_approved_at')->nullable();
            $table->boolean('is_cfo_approved')->nullable();
            $table->integer('cfo_approved_by')->unsigned()->nullable();
            $table->timestamp('cfo_approved_at')->nullable();

            $table->foreign('added_by')->references('id')->on('users');
            $table->foreign('saved_by')->references('id')->on('users');
            $table->foreign('approved_by')->references('id')->on('users');
            $table->foreign('stores_approved_by')->references('id')->on('users');
            $table->foreign('purchases_approved_by')->references('id')->on('users');
            $table->foreign('finance_approved_by')->references('id')->on('users');
            $table->foreign('cfo_approved_by')->references('id')->on('users');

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
