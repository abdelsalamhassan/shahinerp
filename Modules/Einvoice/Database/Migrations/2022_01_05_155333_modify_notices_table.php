<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ModifyNoticesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('notices', function (Blueprint $table) {

            $table->integer('company_id')->unsigned()->after('invoice_id');
            $table->integer('company_address_id')->unsigned()->nullable()->default(null)->after('company_id');
            $table->integer('company_identifier_id')->unsigned()->nullable()->default(null)->after('company_address_id');

            $table->integer('customer_id')->unsigned()->after('company_identifier_id');
            $table->integer('customer_address_id')->unsigned()->nullable()->default(null)->after('customer_id');
            $table->integer('customer_identifier_id')->unsigned()->nullable()->default(null)->after('customer_address_id');

            $table->foreign('company_id')->references('id')->on('companies');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreign('company_address_id')->references('id')->on('addresses');
            $table->foreign('customer_address_id')->references('id')->on('addresses');
            $table->foreign('company_identifier_id')->references('id')->on('identifiers');
            $table->foreign('customer_identifier_id')->references('id')->on('identifiers');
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
        Schema::table('notices', function (Blueprint $table) {
            $table->dropForeign('notices_company_id_foreign');
            $table->dropForeign('notices_company_address_id_foreign');
            $table->dropForeign('notices_company_identifier_id_foreign');
            $table->dropForeign('notices_customer_id_foreign');
            $table->dropForeign('notices_customer_address_id_foreign');
            $table->dropForeign('notices_customer_identifier_id_foreign');

            $table->dropColumn('company_id');
            $table->dropColumn('company_address_id');
            $table->dropColumn('company_identifier_id');
            $table->dropColumn('customer_id');
            $table->dropColumn('customer_address_id');
            $table->dropColumn('customer_identifier_id');
        });
        Schema::enableForeignKeyConstraints();
    }
}
