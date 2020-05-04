<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceEntriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_entries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('entry_code',150)->unique();
            $table->integer('item_id')->unsigned();
            $table->integer('request_id')->unsigned()->nullable()->default(null);
            $table->integer('purchase_id')->unsigned()->nullable()->default(null);
            $table->integer('invoice_id')->unsigned();
            $table->decimal('primary_unit_quantity', 19, 4);
            $table->decimal('unit_quantity_coefficient', 19, 4);
            $table->decimal('secondary_unit_quantity', 19, 4);
            $table->decimal('primary_unit_price', 19, 4);
            $table->decimal('secondary_unit_price', 19, 4);
            $table->decimal('total_price', 19, 4);
            $table->date('expiry_date')->nullable()->default(null);
            $table->text('entry_attachment')->nullable()->default(null);
            $table->text('entry_notes')->nullable()->default(null);
            $table->boolean('is_opening_balance')->default(false);
            $table->boolean('is_approved')->default(false);
            $table->integer('added_by')->unsigned();
            $table->decimal('available_primary_quantity', 19, 4)->nullable();
            $table->decimal('available_secondary_quantity', 19, 4)->nullable();
            $table->foreign('item_id')->references('id')->on('maintenance_items');
            $table->foreign('request_id')->references('id')->on('maintenance_purchace_requests');
            $table->foreign('invoice_id')->references('id')->on('maintenance_invoices');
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
        Schema::dropIfExists('maintenance_entries');
        Schema::enableForeignKeyConstraints();
    }
}
