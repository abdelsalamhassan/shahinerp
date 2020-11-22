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
        Schema::create('contracts', function (Blueprint $table) {
            $table->increments('ContractID');

            $table->string('Name');
            $table->string('Description')->nullable()->default(null);
            $table->integer('ProjectID')->nullable()->default(null);
            $table->integer('StatusID');
            $table->integer('EnquiryID')->nullable()->default(null);
            $table->integer('CustomerID');
            $table->string('Contact')->nullable()->default(null);
            $table->integer('LocationID')->nullable()->default(null);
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
            $table->float('Weight');
            $table->float('Area');
            $table->dateTime('ProductionStartDate')->nullable()->default(null);
            $table->dateTime('ProductionDispatchDate')->nullable()->default(null);
            $table->dateTime('SiteDeliveryDate')->nullable()->default(null);
            $table->dateTime('CompletionDate')->nullable()->default(null);
            $table->string('CadPath')->nullable()->default(null);
            $table->string('CamPath')->nullable()->default(null);
            $table->string('StruWalkerPath')->nullable()->default(null);
            $table->tinyInteger('AddOffcutValue');
            $table->tinyInteger('AddScrapValue');
            $table->tinyInteger('OffcutAllocationToContract');
            $table->string('StruCADPhaseAttributeName')->nullable()->default(null);
            $table->string('StruCADLotAttributeName')->nullable()->default(null);
            $table->string('StruCADDescriptionAttributeName')->nullable()->default(null);
            $table->string('StruCADPaintFinishAttributeName')->nullable()->default(null);
            $table->string('StruCADPrelimAttributeName')->nullable()->default(null);
            $table->tinyInteger('PhaseSource');
            $table->tinyInteger('LotSource');
            $table->string('Notes')->nullable()->default(null);
            $table->string('CreatedBy')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->integer('Version');
            $table->tinyInteger('IndividualMarkTracking');
            $table->tinyInteger('IndividualMarkItemTracking');
            $table->string('CustomerReference')->nullable()->default(null);
            $table->integer('ContractTypeID');
            $table->integer('CurrencyID');
            $table->dateTime('ExchangeRateDate')->nullable()->default(null);
            $table->float('ExchangeRate');
            $table->float('ContractValue');
            $table->float('ContractOriginalValue');
            $table->float('ContractInvoicedValue');
            $table->float('ContractOriginalInvoicedValue');
            $table->tinyInteger('CadUseDocumentManagement');
            $table->tinyInteger('CamUseDocumentManagement');
            $table->tinyInteger('StruWalkerUseDocumentManagement');
            $table->integer('Priority')->nullable()->default(null);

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
        Schema::dropIfExists('contracts');
    }
}
