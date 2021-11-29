<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNoticesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notices', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('invoice_id')->unsigned();
            $table->date('issue_date');
            $table->integer('serial_number');
            $table->string('alpha_serial_number')->nullable()->default(null);
            $table->decimal('total_amount',15,4);
            $table->decimal('total_discount',15,4);
            $table->decimal('total_amount_no_vat',15,4);
            $table->decimal('vat_percentage',15,4);
            $table->decimal('vat_amount',15,4);
            $table->decimal('total_amount_with_vat',15,4);
            $table->text('notes')->nullable()->default(null);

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
        Schema::dropIfExists('notices');
    }
}
