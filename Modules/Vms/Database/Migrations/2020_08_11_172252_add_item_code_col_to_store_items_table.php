<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddItemCodeColToStoreItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('store_items', function (Blueprint $table) {
            $table->string('item_code')->after('id')->nullable()->default(null)->unique();
            $table->integer('item_trademark_id')->unsigned()->nullable()->change();
            $table->string('item_specifications')->nullable()->change();
        });

        Schema::table('store_item_types', function (Blueprint $table) {
            $table->dropUnique(['item_type_ar']);
            $table->dropUnique(['item_type_en']);
            $table->unique(['item_type_ar','item_type_en']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('store_items', function (Blueprint $table) {
            $table->dropColumn('item_code');
            $table->integer('item_trademark_id')->unsigned()->change();
            $table->string('item_specifications')->change();
        });

        Schema::table('store_item_types', function (Blueprint $table) {
            $table->unique(['item_type_ar']);
            $table->unique(['item_type_en']);
            $table->dropUnique(['item_type_ar','item_type_en']);
        });
    }
}
