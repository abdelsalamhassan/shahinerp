<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKitchenIssuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kitchen_issues', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('item_id')->unsigned();
            $table->double('total_secondary_quantity',7,2);
            $table->decimal('total_price',12,2);
            $table->text('issue_attachment')->nullable()->default(null);
            $table->text('issue_notes')->nullable()->default(null);
            $table->integer('added_by')->unsigned();

            $table->foreign('item_id')->references('id')->on('kitchen_items');
            $table->foreign('added_by')->references('id')->on('users');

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
        Schema::dropIfExists('kitchen_issues');
        Schema::enableForeignKeyConstraints();
    }
}
