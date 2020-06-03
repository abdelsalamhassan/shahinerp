<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceIssuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_issues', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('item_id')->unsigned();
            $table->integer('issue_order_id')->unsigned();
            $table->integer('entry_id')->unsigned();
            $table->decimal('primary_quantity', 19, 4);
            $table->decimal('secondary_quantity', 19, 4);
            $table->decimal('total_price', 19, 4);
            $table->text('issue_notes')->nullable();
            $table->foreign('item_id')->references('id')->on('maintenance_items');
            $table->foreign('entry_id')->references('id')->on('maintenance_entries');
            $table->foreign('issue_order_id')->references('id')->on('maintenance_issue_orders');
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
        Schema::dropIfExists('maintenance_issues');
        Schema::disableForeignKeyConstraints();
    }
}
