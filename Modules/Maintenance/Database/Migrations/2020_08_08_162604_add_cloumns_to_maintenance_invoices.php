<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCloumnsToMaintenanceInvoices extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('maintenance_invoices', function (Blueprint $table) {
            $table->boolean('is_vated')->nullable();
            $table->decimal('price_without_vat', 19, 4)->after('total_amount')->default(0.00);
            $table->decimal('vat_percentage', 19, 4)->after('price_without_vat')->default(0.00);
            $table->decimal('vat_amount', 19, 4)->after('vat_percentage')->default(0.00);
            $table->boolean('is_discounted')->nullable();
            $table->decimal('price_before_discount', 19, 4)->after('vat_amount')->default(0.00);
            $table->decimal('price_discount', 19, 4)->after('price_before_discount')->default(0.00);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('maintenance_invoices', function (Blueprint $table) {
            $table->dropColumn('is_vated');
            $table->dropColumn('price_without_vat');
            $table->dropColumn('vat_percentage');
            $table->dropColumn('vat_amount');
            $table->dropColumn('is_discounted');
            $table->dropColumn('price_before_discount');
            $table->dropColumn('price_discount');
        });
    }
}
