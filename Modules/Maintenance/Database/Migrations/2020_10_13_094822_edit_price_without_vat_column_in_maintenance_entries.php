<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class EditPriceWithoutVatColumnInMaintenanceEntries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('maintenance_entries', function (Blueprint $table) {
            $table->renameColumn('price_before_discount', 'discount');
            $table->renameColumn('price_without_vat', 'price_with_taxes');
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
            $table->renameColumn('discount', 'price_before_discount');
            $table->renameColumn('price_with_vat', 'price_without_taxes');
        });

    }
}
