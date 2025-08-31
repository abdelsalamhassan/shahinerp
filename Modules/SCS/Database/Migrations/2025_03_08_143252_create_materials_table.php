<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('name');
            $table->string('specs');
            $table->string('code')->nullable();
            $table->string('finance_code')->nullable();
            $table->string('grade');
            $table->string('unit');
            $table->decimal('unit_weight', 10, 4);
            // New fields for price components
            $table->decimal('raw_material_price', 10, 2)->default(0.00);
            $table->decimal('std_welding_price', 10, 2)->default(0.00);
            $table->decimal('std_mhr_price_for_mfg', 10, 2)->default(0.00);
            $table->decimal('over_head', 10, 2)->default(0.00);
            $table->decimal('machine_depreciation', 10, 2)->default(0.00);

            $table->decimal('unit_book_price', 10, 2);


            $table->foreign('category_id')->references('id')->on('scs_category_materials')->onDelete('cascade');
            $table->integer('added_by')->unsigned();
            $table->foreign('added_by')->references('id')->on('users');

            $table->integer('updated_by')->unsigned()->nullable();
            $table->foreign('updated_by')->references('id')->on('users');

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
        Schema::dropIfExists('materials');
    }
};
