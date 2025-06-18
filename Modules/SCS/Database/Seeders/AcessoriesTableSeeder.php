<?php

namespace Modules\SCS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\SCS\Entities\ScsCategoryMaterial;

class AcessoriesTableSeeder extends Seeder
{
    public function run()
    {
        // Fetch the 'Connection bolts and SDS' category ID (adjust this logic as needed)
        $category = ScsCategoryMaterial::where('name', 'Accessories')->first();
        $categoryId = $category->id;

        $bolts = [
            ['Single sliding door 3x3, single side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Single sliding door 3x4,  single side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Single sliding door 3.5x3.5, single side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Single sliding door 3.5x4.5,  single side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Single sliding door 4.0x4.0, single side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Single sliding door 4.0x4.5,  single side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Double sliding door 5.0x4.0,  single side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Double sliding door 5.0x5.0,  single side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Double sliding door 5.0x6.0,  single side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Double sliding door 60x6.0,  single side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Single sliding door 3x3, double side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Single sliding door 3x4,  double side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Single sliding door 3.5x3.5, double side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Single sliding door 3.5x4.5,  double side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Single sliding door 4.0x4.0, double side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Single sliding door 4.0x4.5,  double side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Double sliding door 5.0x4.0,  double side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Double sliding door 5.0x5.0,  double side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Double sliding door 5.0x6.0,  double side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Double sliding door 60x6.0,  double side sheeted ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Ridge ventilator 300mm throat ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['skylight 1.5mm THK ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['double skylight 1.5mm THK for SWP  ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Sand trap louvers ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['louvers 1m x 1m ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Cage Ladder ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Handrails ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Chequared plates 5mm thk ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Chequared plates 6mm thk ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['Chequared plates 8mm thk ','','', '', 'No', 0.0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],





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
