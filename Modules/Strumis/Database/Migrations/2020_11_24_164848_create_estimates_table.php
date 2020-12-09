<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEstimatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Estimate', function (Blueprint $table) {
            $table->increments('EstimateID');
            $table->string('Name')->unique();
            $table->string('Description')->nullable()->default(null);
            $table->integer('EstimateType')->default(1);
            $table->tinyInteger('UsageEnabled')->default(0);
            $table->integer('FittingsMode')->default(1);
            $table->float('FittingsPerWeight',13,2)->nullable()->default(0);
            $table->float('RatePerWeightValue',13,2)->nullable()->default(0);
            $table->float('HoursPerWeightValue',13,2)->nullable()->default(0);
            $table->float('FabricationRatePerHour',13,2)->nullable()->default(0);
            $table->integer('DefaultGradeID')->nullable()->default(null);
            $table->float('Weight',13,2)->default(0);
            $table->float('Value',13,2)->default(0);
            $table->float('Area',13,2)->default(0);
            $table->string('User1')->nullable()->default(null);
            $table->string('User2')->nullable()->default(null);
            $table->string('User3')->nullable()->default(null);
            $table->string('User4')->nullable()->default(null);
            $table->string('User5')->nullable()->default(null);
            $table->string('User6')->nullable()->default(null);
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->string('CreatedBy')->nullable()->default(null);
            $table->integer('Version')->default(1);
            $table->tinyInteger('System')->nullable()->default(0);
            $table->integer('DefaultPriceSourceID')->default(1);
            $table->integer('StatusID')->default(1);
            $table->tinyInteger('AutomaticallyApplyLabourUsage')->default(0);
            $table->tinyInteger('AssociateFittingsWithItems')->default(0);
            $table->text('CadPath')->nullable()->default(null);
            $table->text('CamPath')->nullable()->default(null);
            $table->text('StruWalkerPath')->nullable()->default(null);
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
        Schema::dropIfExists('Estimate');
        Schema::enableForeignKeyConstraints();
    }
}
