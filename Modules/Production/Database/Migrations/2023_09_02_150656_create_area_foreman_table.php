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
        Schema::create('area_foreman', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('area_id');
            $table->unsignedInteger('foreman_id');
            $table->timestamps();
        });

        \Illuminate\Support\Facades\DB::statement('insert INTO area_foreman(area_id,foreman_id) select area_id,id FROM `foremen`');

        Schema::table('foremen',function (Blueprint $table){
            $table->dropConstrainedForeignId('area_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('area_foreman');
    }
};
