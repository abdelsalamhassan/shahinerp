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
        Schema::create('scs_jobs', function (Blueprint $table) {
            $table->id();
            $table->integer('project_id')->unsigned();
            $table->string('form_type')->default('job');
//            $table->string('inquiry_number')->unique();
//            $table->string('client_name');      // Name of the client
//            $table->string('project_name');     // Name of the project
            $table->string('building_type');    // Type of building (e.g., warehouse, office)
            $table->decimal('building_length', 8, 2); // Building length in meters (e.g., 123456.78)
            $table->decimal('building_width', 8, 2);  // Building width in meters
            $table->boolean('has_crane');       // Indicates if the building has a crane
            $table->boolean('has_mezzanine');   // Indicates if the building has a mezzanine
            $table->integer('revision_number'); // Revision number of the job
            $table->decimal('total_cost', 19, 4)->default(0);
            $table->text('notes')->nullable();

            $table->timestamp('closed_at')->nullable();
            $table->boolean('is_closed')->nullable();
            $table->integer('closed_by')->unsigned()->nullable();
            $table->foreign('closed_by')->references('id')->on('users');

            $table->foreign('project_id')->references('ContractID')->on('Contract');
            $table->unique(['project_id']);

            $table->integer('added_by')->unsigned();
            $table->foreign('added_by')->references('id')->on('users');

            $table->integer('updated_by')->unsigned()->nullable();
            $table->foreign('updated_by')->references('id')->on('users');

            $table->string('pdf_path')->nullable(); // it is archived for export report

            $table->index('project_id');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('scs_jobs');
    }
};
