<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Contract', function (Blueprint $table) {
            $table->increments('ContractID');
            $table->string('Name')->unique();
            $table->string('Description')->nullable()->default(null);
            $table->integer('ProjectID')->nullable()->default(null)->unsigned();
            $table->integer('StatusID')->default(1);
            $table->integer('EnquiryID')->nullable()->default(null);
            $table->integer('CustomerID')->unsigned()->nullable()->default(null);
            $table->string('Contact')->nullable()->default(null);
            $table->integer('LocationID')->nullable()->default(null)->unsigned();
            $table->string('Telephone')->nullable()->default(null);
            $table->string('Fax')->nullable()->default(null);
            $table->string('Mobile')->nullable()->default(null);
            $table->string('Email')->nullable()->default(null);
            $table->integer('AddressID')->nullable()->default(null);
            $table->string('ContractLine1')->nullable()->default(null);
            $table->string('ContractLine2')->nullable()->default(null);
            $table->string('ContractLine3')->nullable()->default(null);
            $table->string('ContractLine4')->nullable()->default(null);
            $table->string('ContractPostCode')->nullable()->default(null);
            $table->integer('ContractCategoryID')->nullable()->default(null);
            $table->integer('DefaultGradeID')->nullable()->default(null);
            $table->string('DefaultPaintFinish')->nullable()->default(null);
            $table->float('Weight',13,2)->default(0);
            $table->float('Area',13,2)->default(0);
            $table->dateTime('ProductionStartDate')->nullable()->default(null);
            $table->dateTime('ProductionDispatchDate')->nullable()->default(null);
            $table->dateTime('SiteDeliveryDate')->nullable()->default(null);
            $table->dateTime('CompletionDate')->nullable()->default(null);
            $table->string('CadPath')->nullable()->default(null);
            $table->string('CamPath')->nullable()->default(null);
            $table->string('StruWalkerPath')->nullable()->default(null);
            $table->tinyInteger('AddOffcutValue')->default(0);
            $table->tinyInteger('AddScrapValue')->default(0);
            $table->tinyInteger('OffcutAllocationToContract')->default(1);
            $table->string('StruCADPhaseAttributeName')->nullable()->default(null);
            $table->string('StruCADLotAttributeName')->nullable()->default(null);
            $table->string('StruCADDescriptionAttributeName')->nullable()->default(null);
            $table->string('StruCADPaintFinishAttributeName')->nullable()->default(null);
            $table->string('StruCADPrelimAttributeName')->nullable()->default(null);
            $table->tinyInteger('PhaseSource')->nullable()->default(null);
            $table->tinyInteger('LotSource')->nullable()->default(null);
            $table->text('Notes')->nullable()->default(null);
            $table->string('CreatedBy')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->integer('Version')->default(1);
            $table->tinyInteger('IndividualMarkTracking')->default(1);
            $table->tinyInteger('IndividualMarkItemTracking')->default(1);
            $table->string('CustomerReference')->nullable()->default(null);
            $table->integer('ContractTypeID')->default(1);
            $table->integer('CurrencyID')->default(1);
            $table->dateTime('ExchangeRateDate')->nullable()->default(null);
            $table->float('ExchangeRate',13,2)->default(1);
            $table->float('ContractValue',13,2)->default(0);
            $table->float('ContractOriginalValue',13,2)->default(0);
            $table->float('ContractInvoicedValue',13,2)->default(0);
            $table->float('ContractOriginalInvoicedValue',13,2)->default(1);
            $table->tinyInteger('CadUseDocumentManagement')->default(0);
            $table->tinyInteger('CamUseDocumentManagement')->default(0);
            $table->tinyInteger('StruWalkerUseDocumentManagement')->default(0);
            $table->integer('Priority')->nullable()->default(1);
            $table->softDeletes();

            $table->foreign('CustomerID')->references('CustomerID')->on('Customer');
            $table->foreign('LocationID')->references('ItemLocationID')->on('ItemLocation');
            $table->foreign('ProjectID')->references('ProjectID')->on('Project');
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
        Schema::dropIfExists('Contract');
        Schema::enableForeignKeyConstraints();
    }
}
