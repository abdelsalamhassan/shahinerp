<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        /*
        // In your migration file (database/migrations/xxxx_xx_xx_create_attendances_table.php)
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->string('pin');
            $table->string('check_in')->nullable(); // Changed from time() to string()
            $table->string('check_out')->nullable(); // Changed from time() to string()
            $table->date('date');
            $table->string('overtime')->nullable();
            $table->timestamps();

            $table->index('pin');
            $table->index('date');
            //$table->unsignedInteger('original_order')->after('id');
        });
        */
        Schema::connection('shahin_erp_db')->create('attendances', function (Blueprint $table) {
            $table->id();
            $table->integer('pin');
            $table->date('date');
            $table->string('check_in')->nullable();
            $table->string('check_out')->nullable();
            $table->string('overtime')->nullable();
            $table->timestamps();

            $table->unique(['pin', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //Schema::dropIfExists('attendances');
        Schema::connection('shahin_erp_db')->dropIfExists('attendances');
    }
};
