<?php

namespace Modules\SCS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\SCS\Entities\ScsCategoryMaterial;

class HrAnglesTableSeeder extends Seeder
{
    public function run()
    {
        // Fetch the 'Hot rolled angles' category ID (adjust this logic as needed)
        $category = ScsCategoryMaterial::where('name', 'Hot rolled angles')->first();

        $categoryId = $category->id;

        // Data for HR Angles (1. the screen after selecting required thickness)
        $hrAngles = [
            ['L40x40x3', 'A572','GR50', null, 'm', 31.4, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['L40x40x4', 'A572','GR50', null, 'm', 39.25, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['L50x50x4', 'A572','GR50', null, 'm', 47.1, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['L50x50x5', 'A572','GR50', null, 'm', 62.8, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['L60x60x5', 'A572','GR50', null, 'm', 78.5, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['L70x70x6', 'A572','GR50', null, 'm', 94.2, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['L80x80x8', 'A572','GR50', null, 'm', 109.9, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['L100x100x8','A572','GR50', null, 'm', 125.6, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['L100x100x10','A572','GR50', null, 'm', 157.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
        ];

        // Insert data into the materials table
        foreach ($hrAngles as $angle) {
            DB::table('materials')->insert([
                'category_id' => $categoryId,
                'name' => $angle[0],
                'specs' => $angle[1],
                'grade' => $angle[2],
                'code' => $angle[3],
                'unit' => $angle[4],
                'unit_weight' => $angle[5],
                'raw_material_price' => $angle[6],
                'std_welding_price' => $angle[7],
                'std_mhr_price_for_mfg' => $angle[8],
                'over_head' => $angle[9],
                'machine_depreciation' => $angle[10],
                'unit_book_price' => $angle[11],
                'added_by' => 1,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
