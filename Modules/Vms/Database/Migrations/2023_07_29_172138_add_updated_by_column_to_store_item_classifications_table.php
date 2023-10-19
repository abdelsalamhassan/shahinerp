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
        Schema::table('store_item_classifications', function (Blueprint $table) {
            $table->integer('updated_by')->nullable()->default(null)->unsigned()->after('created_at');
            $table->foreign('updated_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('store_item_classifications', function (Blueprint $table) {
            Schema::disableForeignKeyConstraints();
            $table->dropConstrainedForeignId('updated_by');
            Schema::enableForeignKeyConstraints();
        });
    }
};