<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
	public function up()
	{
		Schema::create('scs_swp_packing_items', function (Blueprint $table) {
			$table->id();
			$table->foreignId('packing_id')->constrained('scs_swp_packings')->onDelete('cascade');
			$table->unsignedBigInteger('product_content_id')->nullable();
			$table->string('product_title');
			$table->unsignedInteger('quantity')->default(1);
			$table->timestamps();
			$table->index('product_content_id');
		});
	}

	public function down()
	{
		Schema::dropIfExists('scs_swp_packing_items');
	}
};
