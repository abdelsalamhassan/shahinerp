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
            $table->string('job_number');       // Unique job identifier
            $table->string('inquiry_number');   // Inquiry reference number
            $table->string('client_name');      // Name of the client
            $table->string('project_name');     // Name of the project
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

            $table->integer('added_by')->unsigned();
            $table->foreign('added_by')->references('id')->on('users');

            $table->integer('updated_by')->unsigned()->nullable();
            $table->foreign('updated_by')->references('id')->on('users');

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
