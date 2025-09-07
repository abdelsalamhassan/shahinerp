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
//        Schema::table('attendances', function (Blueprint $table) {
//            //
//        });
        Schema::connection('shahin_erp_db')->table('attendances', function (Blueprint $table) {
            $table->time('break_check_in')->nullable()->after('check_out');
            $table->time('break_check_out')->nullable()->after('break_check_in');
            $table->string('discounts_for_lateness')->nullable()->after('overtime');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
//        Schema::table('attendances', function (Blueprint $table) {
//            //
//        });
        Schema::connection('shahin_erp_db')->table('attendances', function (Blueprint $table) {
            $table->dropColumn(['break_check_in', 'break_check_out', 'discounts_for_lateness']);
        });
    }
};
