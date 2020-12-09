<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateContactsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Contact', function (Blueprint $table) {
            $table->increments('ContactID');
            $table->string('Name')->nullable()->default(null);
            $table->string('Title');
            $table->string('FirstName');
            $table->string('Surname');
            $table->string('JobTitle')->nullable()->default(null);
            $table->string('CompanyNumber')->nullable()->default(null);
            $table->string('HomeNumber')->nullable()->default(null);
            $table->string('MobileNumber')->nullable()->default(null);
            $table->string('Fax')->nullable()->default(null);
            $table->string('Email1')->nullable()->default(null);
            $table->string('Email2')->nullable()->default(null);
            $table->text('Notes')->nullable()->default(null);
            $table->dateTime('UpdatedOn')->nullable()->default(null);
            $table->string('UpdatedBy')->nullable()->default(null);
            $table->dateTime('CreatedOn')->nullable()->default(null);
            $table->string('CreatedBy')->nullable()->default(null);
            $table->integer('Version')->default(1);
            $table->tinyInteger('System')->nullable()->default(0);
            $table->integer('CompanyTypeID')->default(3);
            $table->integer('CompanyID');
            $table->tinyInteger('IsDocumentManagementContact')->default(1);
            $table->integer('DefaultResponseDays')->default(0);
            $table->tinyInteger('DefaultAcknowledgement')->nullable()->default(0);
            $table->integer('DocumentTransmittalReasonID')->nullable()->default(null);
            $table->integer('Copies')->nullable()->default(1);
            $table->integer('PriorityID')->nullable()->default(3);
            $table->float('MaxEmailSize',13,2)->default(0);
            $table->longText('Signature')->nullable()->default(null);
            $table->string('Password')->nullable()->default(null);
            $table->string('Login')->nullable()->default(null);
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
        Schema::dropIfExists('Contact');
        Schema::enableForeignKeyConstraints();
    }
}
