<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMaintenanceJobOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_job_orders', function (Blueprint $table) {
            $table->increments('id');
            $table->string('number')->unique();
            $table->date('date');
            $table->text('problem')->nullable();
            $table->text('inspection_before_work')->nullable();
            $table->text('work_performed')->nullable();
            $table->text('job_order_attachment')->nullable();
            $table->decimal('total_cost',19,4)->default(0);
            $table->boolean('is_closed')->default(false);
            $table->timestamp('closed_at')->nullable();
            $table->integer('added_by')->unsigned();
            $table->integer('deliverd_to')->unsigned();
            $table->integer('closed_by')->unsigned()->nullable();

            $table->foreign('added_by')->references('id')->on('users');
            $table->foreign('deliverd_to')->references('id')->on('users');
            $table->foreign('closed_by')->references('id')->on('users');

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
        Schema::dropIfExists('maintenance_job_orders'); 
        Schema::enableForeignKeyConstraints();
    }
}
