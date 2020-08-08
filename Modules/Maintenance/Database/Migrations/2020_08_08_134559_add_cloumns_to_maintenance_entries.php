<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCloumnsToMaintenanceEntries extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('maintenance_entries', function (Blueprint $table) {
            $table->integer('shelve_id')->unsigned()->nullable();
            $table->integer('storage_id')->unsigned()->nullable();

            $table->decimal('price_without_vat', 19, 4)->after('total_price')->default(0.00);
            $table->decimal('vat_percentage', 19, 4)->after('price_without_vat')->default(0.00);
            $table->decimal('vat_amount', 19, 4)->after('vat_percentage')->default(0.00);
            $table->decimal('price_before_discount', 19, 4)->after('vat_amount')->default(0.00);
            $table->decimal('price_discount', 19, 4)->after('price_before_discount')->default(0.00);

            $table->foreign('shelve_id')->references('id')->on('maintenance_shelves'); //Shelve Foreign Key
            $table->foreign('storage_id')->references('id')->on('maintenance_storages'); //Storage Foreign Key
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('maintenance_entries', function (Blueprint $table) {
            $table->dropForeign(['shelve_id']);
            $table->dropColumn('shelve_id');
            $table->dropForeign(['storage_id']);
            $table->dropColumn('storage_id');
            $table->dropColumn('price_without_vat');
            $table->dropColumn('vat_percentage');
            $table->dropColumn('vat_amount');
            $table->dropColumn('price_before_discount');
            $table->dropColumn('price_discount');
        });
    }
}
