<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnquiriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->increments('EnquiryID');
            $table->string('Name');
            $table->integer('CustomerID');
            $table->string('Contact')->nullable()->default(null);
            $table->string('Telephone')->nullable()->default(null);
            $table->string('Fax')->nullable()->default(null);
            $table->string('Mobile')->nullable()->default(null);
            $table->string('Email')->nullable()->default(null);
            $table->string('AddressID')->nullable()->default(null);
            $table->string('Line1')->nullable()->default(null);
            $table->string('Line2')->nullable()->default(null);
            $table->string('Line3')->nullable()->default(null);
            $table->string('Line4')->nullable()->default(null);
            $table->string('Postcode')->nullable()->default(null);
            $table->integer('EnquiryCategoryID')->nullable()->default(null);
            $table->integer('AsQuoteID')->nullable()->default(null);
            $table->integer('EstimateID')->nullable()->default(null);
            $table->string('Project')->nullable()->default(null);
            $table->string('Location')->nullable()->default(null);
            $table->integer('SalesAreaID')->nullable()->default(null);
            $table->integer('BuildingTypeID')->nullable()->default(null);
            $table->float('EnquirySize')->nullable()->default(null);
            $table->float('EnquiryWeight')->nullable()->default(null);
            $table->integer('DesignTypeID')->nullable()->default(null);
            $table->integer('DesignerID')->nullable()->default(null);
            $table->integer('ArchitectID')->nullable()->default(null);
            $table->integer('EngineerID')->nullable()->default(null);
            $table->integer('QuantitySurveyorID')->nullable()->default(null);
            $table->dateTime('DesignStartDate')->nullable()->default(null);
            $table->dateTime('DesignFinishDate')->nullable()->default(null);
            $table->integer('StatusID');
            $table->dateTime('BidDate')->nullable()->default(null);
            $table->dateTime('DateWon')->nullable()->default(null);
            $table->integer('ContractID')->nullable()->default(null);
            $table->float('FinalWeight')->nullable()->default(null);
            $table->float('FinalArea')->nullable()->default(null);
            $table->float('FinalValue')->nullable()->default(null);
            $table->float('PercentReturn')->nullable()->default(null);
            $table->dateTime('EnquiryReceived')->nullable()->default(null);
            $table->dateTime('TenderReturnDate')->nullable()->default(null);
            $table->dateTime('DeclinedDate')->nullable()->default(null);
            $table->dateTime('OrderStartDate')->nullable()->default(null);
            $table->dateTime('SteelStartDate')->nullable()->default(null);
            $table->text('Notes')->nullable()->default(null);
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->string('CreatedBy')->nullable()->default(null);
            $table->integer('Version');
            $table->tinyInteger('System')->nullable()->default(null);
            $table->integer('EnquiryStatusID');
            $table->text('TermsAndConditions')->nullable()->default(null);
            $table->tinyInteger('IncludeTermsAndConditions');
            $table->text('ScopeOfWork')->nullable()->default(null);
            $table->tinyInteger('IncludeScopeOfWork');
            $table->text('Includes')->nullable()->default(null);
            $table->tinyInteger('IncludeIncludes');
            $table->text('Excludes')->nullable()->default(null);
            $table->tinyInteger('IncludeExcludes');
            $table->tinyInteger('UseFinalWeight');
            $table->float('AdjustedWeight');
            $table->tinyInteger('UseFinalValue');
            $table->float('AdjustedValue');
            $table->integer('ContactID')->nullable()->default(null);
            $table->tinyInteger('IncludeBreakdown');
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
        Schema::dropIfExists('enquiries');
    }
}
