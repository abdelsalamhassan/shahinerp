<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCustodiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('custodies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('custody_number')->comment('unique automatic serial');
            $table->string('additional_custody_number')->comment(' manually number')->nullable();
            $table->integer('custodian_id')->unsigned();//custody owner
            $table->integer('custody_type_id')->unsigned();
            $table->date('custody_date');
            $table->decimal('total_price',19,4)->default(null)->nullable();
            $table->text('price_in_words')->default(null)->nullable();
            $table->text('custody_attachment')->nullable()->default(null);
            $table->text('pr_attachment')->nullable()->default(null);
            $table->text('custody_notes')->nullable()->default(null);

            $table->integer('added_by')->unsigned()->nullable()->default(null);
            $table->foreign('added_by')->references('id')->on('users');
            // Receiver
            $table->boolean('is_saved')->default(false);
            $table->timestamp('saved_at')->nullable()->default(null);
            $table->integer('saved_by')->unsigned()->nullable()->default(null);
            $table->foreign('saved_by')->references('id')->on('users');
            // Accountant
            $table->boolean('is_accounting_approved')->nullable()->default(null);
            $table->timestamp('accounting_approved_at')->nullable()->default(null);
            $table->integer('accounting_approved_by')->unsigned()->nullable()->default(null);
            $table->foreign('accounting_approved_by')->references('id')->on('users');
            // Manager
            $table->boolean('is_manager_approved')->nullable()->default(null);
            $table->timestamp('manager_approved_at')->nullable()->default(null);
            $table->integer('manager_approved_by')->unsigned()->nullable()->default(null);
            $table->foreign('manager_approved_by')->references('id')->on('users');

            $table->foreign('custodian_id')->references('id')->on('custodians');
            $table->foreign('custody_type_id')->references('id')->on('custody_types');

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
        Schema::dropIfExists('custodies');
    }
}
