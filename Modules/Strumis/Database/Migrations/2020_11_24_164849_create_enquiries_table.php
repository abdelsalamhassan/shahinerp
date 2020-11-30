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
        Schema::create('Enquiry', function (Blueprint $table) {
            $table->increments('EnquiryID');
            $table->string('Name')->unique();
            $table->integer('CustomerID')->unsigned()->nullable()->default(null);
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
            $table->float('EnquirySize',10,3)->nullable()->default(null);
            $table->float('EnquiryWeight',10,3)->nullable()->default(null);
            $table->integer('DesignTypeID')->nullable()->default(null);
            $table->integer('DesignerID')->nullable()->default(null);
            $table->integer('ArchitectID')->nullable()->default(null);
            $table->integer('EngineerID')->nullable()->default(null);
            $table->integer('QuantitySurveyorID')->nullable()->default(null);
            $table->dateTime('DesignStartDate')->nullable()->default(null);
            $table->dateTime('DesignFinishDate')->nullable()->default(null);
            $table->integer('StatusID')->default(3);
            $table->dateTime('BidDate')->nullable()->default(null);
            $table->dateTime('DateWon')->nullable()->default(null);
            $table->integer('ContractID')->nullable()->default(null);
            $table->float('FinalWeight',10,3)->nullable()->default(null);
            $table->float('FinalArea',10,3)->nullable()->default(null);
            $table->float('FinalValue',10,3)->nullable()->default(null);
            $table->float('PercentReturn',10,3)->nullable()->default(null);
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
            $table->integer('Version')->default(1);
            $table->tinyInteger('System')->nullable()->default(0);
            $table->integer('EnquiryStatusID')->default(1);
            $table->text('TermsAndConditions')->nullable()->default(null);
            $table->tinyInteger('IncludeTermsAndConditions')->default(0);
            $table->text('ScopeOfWork')->nullable()->default(null);
            $table->tinyInteger('IncludeScopeOfWork')->default(0);
            $table->text('Includes')->nullable()->default(null);
            $table->tinyInteger('IncludeIncludes')->default(0);
            $table->text('Excludes')->nullable()->default(null);
            $table->tinyInteger('IncludeExcludes')->default(0);
            $table->tinyInteger('UseFinalWeight')->default(0);
            $table->float('AdjustedWeight',10,3)->default(0);
            $table->tinyInteger('UseFinalValue')->default(0);
            $table->float('AdjustedValue',10,3)->default(0);
            $table->integer('ContactID')->nullable()->default(null);
            $table->tinyInteger('IncludeBreakdown')->default(0);
            $table->softDeletes();

            $table->foreign('CustomerID')->references('CustomerID')->on('Customer');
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
        Schema::dropIfExists('Enquiry');
        Schema::enableForeignKeyConstraints();
    }
}
