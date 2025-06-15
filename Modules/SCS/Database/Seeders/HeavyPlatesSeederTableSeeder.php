<?php

namespace Modules\SCS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\SCS\Entities\ScsCategoryMaterial;

class HeavyPlatesSeederTableSeeder extends Seeder
{
    public function run()
    {
        // Fetch the 'Heavy plates' category ID (adjust this logic as needed)
        $category = ScsCategoryMaterial::where('name', 'Heavy plates')->first();

        $categoryId = $category->id;

        // Steel density (kg/m³)
        $density = 7850;

        // Data for Heavy Plates (1. the screen after selecting required thickness)
        $heavyPlates = [
            ['Plate 30mm', 'ASTM A572', 'KSI 50', null, 'm2', 0.0 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 35mm', 'ASTM A572', 'KSI 50', null, 'm2', 0.0 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 40mm', 'ASTM A572', 'KSI 50', null, 'm2', 0.0 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 45mm', 'ASTM A572', 'KSI 50', null, 'm2', 0.0 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 50mm', 'ASTM A572', 'KSI 50', null, 'm2', 0.0 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 60mm', 'ASTM A572', 'KSI 50', null, 'm2', 0.0 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 70mm', 'ASTM A572', 'KSI 50', null, 'm2', 0.0 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 80mm', 'ASTM A572', 'KSI 50', null, 'm2', 0.0 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 100mm','ASTM A572', 'KSI 50', null, 'm2', 0.0 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Plate 120mm','ASTM A572', 'KSI 50', null, 'm2', 0.0 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
        ];

        // Insert data into the materials table
        foreach ($heavyPlates as $plate) {
            DB::table('materials')->insert([
                'category_id' => $categoryId,
                'name' => $plate[0],
                'specs' => $plate[1],
                'grade' => $plate[2],
                'code' => $plate[3],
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
