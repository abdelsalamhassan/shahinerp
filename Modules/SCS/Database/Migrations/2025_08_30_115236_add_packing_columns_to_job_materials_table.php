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
        Schema::table('job_materials', function (Blueprint $table) {
            $table->boolean('is_packing')->default(false)->after('added_by');
            $table->unsignedBigInteger('packing_id')->nullable()->after('is_packing');
            $table->unsignedBigInteger('packing_item_id')->nullable()->after('packing_id');
            $table->string('packing_name')->nullable()->after('packing_item_id');
            $table->string('item_name')->nullable()->after('packing_name');
            $table->integer('item_quantity')->nullable()->after('item_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('job_materials', function (Blueprint $table) {
            $table->dropColumn([
                'is_packing',
                'packing_id',
                'packing_item_id',
                'packing_name',
                'item_name',
                'item_quantity'
            ]);
        });
    }
};
