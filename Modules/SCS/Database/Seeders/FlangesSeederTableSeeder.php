<?php

namespace Modules\SCS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\SCS\Entities\ScsCategoryMaterial;

class FlangesSeederTableSeeder extends Seeder
{
    public function run()
    {
        // Fetch the 'Flanges' category ID (adjust this logic as needed)
        $category = ScsCategoryMaterial::where('name', 'Flanges')->first();
        $categoryId = $category->id;

        $density = 7850; // Density of steel in kg/m³

        $flangeFlatBars = [
            ['125x5', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.125 * 0.005 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['125x6', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.125 * 0.006 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['150x5', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.150 * 0.005 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['150x6', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.150 * 0.006 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['150x8', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.150 * 0.008 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['175x6', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.175 * 0.006 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['175x8', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.175 * 0.008 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['175x10', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.175 * 0.010 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['200x6', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.200 * 0.006 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['200x8', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.200 * 0.008 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['200x10', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.200 * 0.010 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['200x12', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.200 * 0.012 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['225x8', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.225 * 0.008 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['225x10', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.225 * 0.010 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['225x12', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.225 * 0.012 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['250x8', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.250 * 0.008 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['250x10', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.250 * 0.010 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['250x12', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.250 * 0.012 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['250x14', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.250 * 0.014 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['280x10', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.280 * 0.010 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['280x12', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.280 * 0.012 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['280x14', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.280 * 0.014 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['280x16', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.280 * 0.016 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['280x20', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.280 * 0.020 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['300x10', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.300 * 0.010 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['300x12', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.300 * 0.012 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['300x14', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.300 * 0.014 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['300x16', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.300 * 0.016 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['300x20', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.300 * 0.020 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['325x10', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.325 * 0.010 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['325x12', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.325 * 0.012 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['325x14', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.325 * 0.014 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['325x16', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.325 * 0.016 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['325x20', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.325 * 0.020 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['350x12', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.350 * 0.012 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['350x14', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.350 * 0.014 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['350x16', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.350 * 0.016 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['350x20', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.350 * 0.020 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['350x24', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.350 * 0.024 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['375x12', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.375 * 0.012 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['375x14', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.375 * 0.014 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['375x16', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.375 * 0.016 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['375x20', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.375 * 0.020 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['375x24', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.375 * 0.024 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['395x12', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.395 * 0.012 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['395x14', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.395 * 0.014 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['395x16', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.395 * 0.016 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['395x20', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.395 * 0.020 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
            ['395x24', 'ASTM A572 50 KSI', '50 KSI', null, 'm', 0.395 * 0.024 * $density, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00],
        ];

        // Insert data into the materials table
        foreach ($flangeFlatBars as $flatBar) {
            DB::table('materials')->insert([
                'category_id' => $categoryId,
                'name' => $flatBar[0],
                'specs' => $flatBar[1],
                'grade' => $flatBar[2],
                'code' => $flatBar[3],
                'unit' => $flatBar[4],
                'unit_weight' => $flatBar[5],
                'raw_material_price' => $flatBar[6],
                'std_welding_price' => $flatBar[7],
                'std_mhr_price_for_mfg' => $flatBar[8],
                'over_head' => $flatBar[9],
                'machine_depreciation' => $flatBar[10],
                'unit_book_price' => $flatBar[11],
                'added_by' => 1,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
