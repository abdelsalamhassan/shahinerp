<?php

namespace Modules\SCS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\SCS\Entities\ScsCategoryMaterial;

class TrimsFlashingTableSeeder extends Seeder
{
    public function run()
    {
        // Fetch the 'Connection bolts and SDS' category ID (adjust this logic as needed)
        $category = ScsCategoryMaterial::where('name', 'Trims and flashing')->first();
        $categoryId = $category->id;

        $bolts = [
            ['Rake trim 26GA, Plain Galv. ','','GR65,fy 450', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Eave trim 26GA, Plain Galv. ','','GR65,fy 450', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Expansion flashing  26GA, Plain Galv. ','','GR65,fy 450', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Eave gutter 26GA, Plain Galv. ','','GR65,fy 450', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Down spout 26 GA, plain galv.','','GR65,fy 450', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Drip trim 26 GA, Plain Galv. ','','GR65,fy 450', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Fascia cap flashing 26 GA, Plain Galv. ','','GR65,fy 450', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Rake trim 24GA, Plain Galv. ','','GR65,fy 450', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Eave trim 24GA, Plain Galv. ','','GR65,fy 450', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Expansion flashing  24GA, Plain Galv. ','','GR65,fy 450', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Eave gutter 24GA, Plain Galv. ','','GR65,fy 450', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Down spout 24 GA, plain galv.','','GR65,fy 450', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Drip trim 24 GA, Plain Galv.','','GR65,fy 450', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Valley gutter 24 GA, Plain Galv.','','GR65,fy 450', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],




        ];

        // Insert data into the materials table
        foreach ($bolts as $bolt) {
            DB::table('materials')->insert([
                'category_id' => $categoryId,
                'name' => $bolt[0],
                'specs' => $bolt[1],
                'grade' => $bolt[2],
                'code' => $bolt[3],
                'unit' => $bolt[4],
                'unit_weight' => $bolt[5],
                'raw_material_price' => $bolt[6],
                'std_welding_price' => $bolt[7],
                'std_mhr_price_for_mfg' => $bolt[8],
                'over_head' => $bolt[9],
                'machine_depreciation' => $bolt[10],
                'unit_book_price' => $bolt[11],
                'added_by' => 1,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
