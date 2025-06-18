<?php

namespace Modules\SCS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\SCS\Entities\ScsCategoryMaterial;

class WebPlatesSeeder extends Seeder
{
    public function run()
    {
        // Fetch the 'web plates' category ID (adjust this logic as needed)
        $category = ScsCategoryMaterial::where('name', 'Web plates')->first();
            //        if (!$category) {
//            $category = ScsCategoryMaterial::create([
//                'parent_category' => 'steel',
//                'name' => 'Web plates',
//                'description' => 'Web plates',
//                'added_by' => 1,
//                'updated_by' => null,
//            ]);
//        }
        $categoryId = $category->id;

        // Data for Web Plates (1. the screen after selecting required thickness)
        $webPlates = [
            ['Plate 4mm', 'ASTM A572', '50 KSI', null, 'm2', 31.4, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 5mm', 'ASTM A572', '50 KSI', null, 'm2', 39.25, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 6mm', 'ASTM A572', '50 KSI', null, 'm2', 47.1, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 8mm', 'ASTM A572', '50 KSI', null, 'm2', 62.8, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 10mm', 'ASTM A572', '50 KSI', null, 'm2', 78.5, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 12mm', 'ASTM A572', '50 KSI', null, 'm2', 94.2, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 14mm', 'ASTM A572', '50 KSI', null, 'm2', 109.9, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 16mm', 'ASTM A572', '50 KSI', null, 'm2', 125.6, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 20mm', 'ASTM A572', '50 KSI', null, 'm2', 157.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 24mm', 'ASTM A572', '50 KSI', null, 'm2', 188.4, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
        ];

        // Insert data into the materials table
        foreach ($webPlates as $plate) {
            DB::table('materials')->insert([
                'category_id' => $categoryId,
                'name' => $plate[0],
                'specs' => $plate[1],
                'grade' => $plate[2],
                'code' => $plate[3], // Now set to null
                'unit' => $plate[4],
                'unit_weight' => $plate[5],
                'raw_material_price' => $plate[6],
                'std_welding_price' => $plate[7],
                'std_mhr_price_for_mfg' => $plate[8],
                'over_head' => $plate[9],
                'machine_depreciation' => $plate[10],
                'unit_book_price' => $plate[11],
                'added_by' => 1,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
