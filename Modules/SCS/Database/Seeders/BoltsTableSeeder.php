<?php

namespace Modules\SCS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\SCS\Entities\ScsCategoryMaterial;

class BoltsTableSeeder extends Seeder
{
    public function run()
    {
        // Fetch the 'Connection bolts and SDS' category ID (adjust this logic as needed)
        $category = ScsCategoryMaterial::where('name', 'Connection bolts')->first();
        $categoryId = $category->id;

        $bolts = [
            ['bolt 12mm Dia', 'ASTM 307', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 12mm DIA x 30mm', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 12mm DIA x 40mm', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 16mm DIA x 50mm', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 16mm DIA x 65mm', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 20mm DIA x 60mm', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 20mm DIA x 75mm', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 24mm DIA x 75mm', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 24mm DIA x 100mm', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 27mm DIA x 90mm', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 27mm DIA x 115mm', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 30mm DIA x 100mm', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 30mm DIA x 125mm', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 32mm DIA x 110mm', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 32mm DIA x 135mm', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 12mm DIA x 30mm , HDG', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 12mm DIA x 40mm , HDG', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 16mm DIA x 50mm , HDG', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 16mm DIA x 65mm , HDG', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 20mm DIA x 60mm , HDG', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 20mm DIA x 75mm , HDG', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 24mm DIA x 75mm , HDG', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 24mm DIA x 100mm , HDG', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 27mm DIA x 90mm , HDG', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 27mm DIA x 115mm , HDG', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 30mm DIA x 100mm , HDG', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 30mm DIA x 125mm , HDG', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 32mm DIA x 110mm , HDG', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['HS bolts 32mm DIA x 135mm , HDG', 'ASTM A325', '', null, 'NO', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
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
