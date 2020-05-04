<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceIssueQuantitiesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('maintenance_issue_quantities', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('issue_id')->unsigned();
            $table->integer('entry_id')->unsigned();
            $table->decimal('primary_unit_quantity', 19, 4);
            $table->decimal('secondary_unit_quantity', 19, 4);
            $table->decimal('primary_unit_price', 19, 4);
            $table->decimal('secondary_unit_price', 19, 4);
            $table->decimal('total_price', 19, 4);
            $table->foreign('issue_id')->references('id')->on('maintenance_issues');
            $table->foreign('entry_id')->references('id')->on('maintenance_entries');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('maintenance_issue_quantities');
        Schema::disableForeignKeyConstraints();
    }
}
