<?php

namespace Modules\SCS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\SCS\Entities\ScsCategoryMaterial;

class HRTubesTableSeeder extends Seeder
{
    public function run()
    {
        // Fetch the 'Connection bolts and SDS' category ID (adjust this logic as needed)
        $category = ScsCategoryMaterial::where('name', 'Hot rolled tubes')->first();
        $categoryId = $category->id;

        $bolts = [
            ['SHS100x100x4', 'A572','GR50', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['SHS120x120x4', 'A572','GR50', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['SHS140x140x5', 'A572','GR50', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['SHS180x180x5', 'A572','GR50', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['SHS200x200x5 ', 'A572','GR50', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['SHS200x200x6', 'A572','GR50', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['SHS250x250x5', 'A572','GR50', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['SHS250x250x6', 'A572','GR50', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['SHS250x250x8', 'A572','GR50', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['SHS300x300x6', 'A572','GR50', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['SHS300x300x8', 'A572','GR50', '', 'm', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],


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
