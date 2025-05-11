<?php

namespace Modules\SCS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\SCS\Entities\ScsCategoryMaterial;

class CategoryMaterialsSeederTableSeeder extends Seeder
{
    public function run()
    {
        $categories = [
           /* [
                'parent_category' => 'steel',
                'name' => 'Connection bolts and SDS',
                'description' => 'Materials for connection bolts and SDS',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'parent_category' => 'steel',
                'name' => 'Hot rolled angles',
                'description' => 'Materials for hot rolled angles',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'parent_category' => 'steel',
                'name' => 'Hot rolled tubes',
                'description' => 'Materials for hot rolled tubes',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'parent_category' => 'steel',
                'name' => 'Hot rolled channels',
                'description' => 'Materials for hot rolled channels',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'parent_category' => 'steel',
                'name' => 'CF 2F sections',
                'description' => 'Materials for CF 2F sections',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'parent_category' => 'steel',
                'name' => 'CF sections',
                'description' => 'Materials for CF sections',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'parent_category' => 'steel',
                'name' => 'Single skin sheeting (Plain)',
                'description' => 'Materials for single skin sheeting (Plain)',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'parent_category' => 'steel',
                'name' => 'Single skin sheeting (Cir.)',
                'description' => 'Materials for single skin sheeting (Cir.)',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'parent_category' => 'steel',
                'name' => 'SWP',
                'description' => 'Materials for SWP',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'parent_category' => 'steel',
                'name' => 'Time and fishing',
                'description' => 'Materials for time and fishing',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'parent_category' => 'steel',
                'name' => 'Accessories',
                'description' => 'Materials for accessories',
                'added_by' => 1,
                'updated_by' => null,
            ],*/
            [
                'parent_category' => 'AA',
                'name' => 'Buyouts',
                'description' => 'Materials for buyouts',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'parent_category' => 'CO',
                'name' => 'Skids',
                'description' => 'Materials for skids',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'parent_category' => 'BO',
                'name' => 'Flanges',
                'description' => 'Materials for flanges (see flanges sheet - Heavy plates sheet)',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'parent_category' => 'steel',
                'name' => 'Web plates',
                'description' => 'Materials for web plates',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'parent_category' => 'steel',
                'name' => 'Heavy Plates',
                'description' => 'Materials for heavyPlates',
                'added_by' => 1,
                'updated_by' => null,
            ],
        ];

        foreach ($categories as $category) {
            ScsCategoryMaterial::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
