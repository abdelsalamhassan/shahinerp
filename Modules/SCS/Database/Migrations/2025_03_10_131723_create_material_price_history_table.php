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
        Schema::create('material_price_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('material_id');
            $table->decimal('old_price', 10, 2)->nullable(); // Previous price, nullable for first entry
            $table->decimal('new_price', 10, 2); // New price after update
            $table->timestamp('changed_at'); // When the change occurred
            $table->string('update_method', 50)->nullable(); // e.g., 'manual', 'excel'

            $table->foreign('material_id')->references('id')->on('materials')->onDelete('cascade');

            $table->integer('updated_by')->unsigned()->nullable();
            $table->foreign('updated_by')->references('id')->on('users');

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
        Schema::dropIfExists('material_price_history');
    }
};
