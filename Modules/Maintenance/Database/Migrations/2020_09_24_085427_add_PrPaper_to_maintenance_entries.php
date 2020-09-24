<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPrPaperToMaintenanceEntries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('maintenance_entries', function (Blueprint $table) {
            $table->integer('pr_paper_serial')->nullable();
            $table->boolean('status')->default(false);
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
            $table->dropColumn('pr_paper_serial');
            $table->dropColumn('status');
        });
    }
}
