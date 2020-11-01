<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddInvoiceDiscountToMaintenanceEntries extends Migration
{
     /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('maintenance_entries', function (Blueprint $table) {
            $table->decimal('invoice_discount', 19, 4)->default(0);
        });
        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('maintenance_entries', function (Blueprint $table) {
            $table->dropColumn('invoice_discount');
        });

    }
}
