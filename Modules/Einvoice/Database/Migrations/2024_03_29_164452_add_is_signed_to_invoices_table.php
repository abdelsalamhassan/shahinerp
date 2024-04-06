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
        Schema::table('invoices', function (Blueprint $table) {
            // Add a boolean column for 'is_signed' and default it to false
            $table->boolean('is_signed')->default(0)->after('qr_data')->index()->comment('is send to zataca');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Drop the 'is_signed' column
            $table->dropColumn('is_signed');
        });
    }
};
