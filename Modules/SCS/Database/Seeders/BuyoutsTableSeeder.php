<?php

namespace Modules\SCS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\SCS\Entities\ScsCategoryMaterial;

class BuyoutsTableSeeder extends Seeder
{
    public function run()
    {
        // Fetch the 'Connection bolts and SDS' category ID (adjust this logic as needed)
        $category = ScsCategoryMaterial::where('name', 'Buyouts')->first();
        $categoryId = $category->id;

        $bolts = [
            ['RUD 4x5','','GR65,fy 450', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['RUD 4x6','','GR65,fy 450', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['RUD 5x5','','GR65,fy 450', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['RUD 5x6','','GR65,fy 450', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['RUD 6x6','','GR65,fy 450', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['RUD 6x7','','GR65,fy 450', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Aluminum glazed windows 1x1','','GR65,fy 450', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['roof curb 600x600mm carrying 150 kg ','','GR65,fy 450', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['roof curb 900x900mm carrying 250 kg ','','GR65,fy 450', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['roof curb 1200x1200mm carrying 400 kg ','','GR65,fy 450', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Primary steel HDG ','','GR65,fy 450', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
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
