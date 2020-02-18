<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKitchenIssueQuantitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kitchen_issue_quantities', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('issue_id')->unsigned();
            $table->integer('quantity_id')->unsigned();
            $table->decimal('primary_unit_quantity',19,4);
            $table->decimal('secondary_unit_quantity',19,4);
            $table->decimal('primary_unit_price',19,4);
            $table->decimal('secondary_unit_price',19,4);
            $table->decimal('total_price',19,4);
            $table->foreign('issue_id')->references('id')->on('kitchen_issues');
            $table->foreign('quantity_id')->references('id')->on('kitchen_quantities');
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
        Schema::dropIfExists('kitchen_issue_quantities');
        Schema::enableForeignKeyConstraints();
    }
}
