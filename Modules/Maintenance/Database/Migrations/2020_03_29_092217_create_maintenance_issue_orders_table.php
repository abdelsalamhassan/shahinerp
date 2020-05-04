<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceIssueOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_issue_orders', function (Blueprint $table) {
            $table->increments('id');
            $table->string('number')->unique();
            $table->date('date');
            $table->text('notes')->nullable()->default(null);
            $table->text('attachment')->nullable()->default(null);
            $table->boolean('is_saved')->default(false);
            $table->integer('saved_by')->unsigned()->nullable()->default(null);
            $table->timestamp('saved_at')->nullable()->default(null);
            $table->decimal('total_price', 19, 4)->default(0.00);
            $table->integer('added_by')->unsigned();
            $table->foreign('added_by')->references('id')->on('users');
            $table->foreign('saved_by')->references('id')->on('users');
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
        Schema::dropIfExists('maintenance_issue_orders');
        Schema::enableForeignKeyConstraints();
    }
}
