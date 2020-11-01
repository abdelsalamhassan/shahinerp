<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddEntriesDiscountToMaintenanceInvoices extends Migration
{
   /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('maintenance_invoices', function (Blueprint $table) {
            $table->decimal('entries_discount', 19, 4)->default(0);
        });
        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('maintenance_invoices', function (Blueprint $table) {
            $table->dropColumn('entries_discount');
        });
    }
}
