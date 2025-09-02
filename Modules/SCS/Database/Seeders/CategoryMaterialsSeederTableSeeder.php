<?php

namespace Modules\SCS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Modules\SCS\Entities\ScsCategoryMaterial;

class CategoryMaterialsSeederTableSeeder extends Seeder
{
    public function run()
    {
        Model::unguard();
        Schema::disableForeignKeyConstraints();
        ScsCategoryMaterial::truncate();
        Schema::enableForeignKeyConstraints();
        $categories = [
            [
                'id' => 1,
                'parent_category' => 'steel',
                'name' => 'Web plates',
                'description' => 'Web plates',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 2,
                'parent_category' => 'BO',
                'name' => 'Flanges',
                'description' => 'Flanges',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 3,
                'parent_category' => 'steel',
                'name' => 'Heavy plates',
                'description' => 'Heavy plates',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 4,
                'parent_category' => 'steel',
                'name' => 'Connection bolts',
                'description' => 'Connection bolts and SDS',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 5,
                'parent_category' => 'steel',
                'name' => 'Hot rolled angles',
                'description' => 'Hot rolled angles',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 6,
                'parent_category' => 'steel',
                'name' => 'Hot rolled tubes',
                'description' => 'Hot rolled tubes',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 7,
                'parent_category' => 'steel',
                'name' => 'Hot rolled pipes',
                'description' => 'Hot rolled pipes',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 8,
                'parent_category' => 'steel',
                'name' => 'Hot rolled channels',
                'description' => 'Hot rolled channels',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 9,
                'parent_category' => 'steel',
                'name' => 'CF Z sections',
                'description' => 'CF Z sections',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 10,
                'parent_category' => 'steel',
                'name' => 'CF C sections',
                'description' => 'CF C sections',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 11,
                'parent_category' => 'steel',
                'name' => 'Single skin sheeting galv',
                'description' => 'Single skin sheeting (Plain Galv.)',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 12,
                'parent_category' => 'steel',
                'name' => 'Single skin sheeting Clr',
                'description' => 'Single skin sheeting (Clr.)',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 13,
                'parent_category' => 'steel',
                'name' => 'SWP',
                'description' => 'SWP',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 14,
                'parent_category' => 'steel',
                'name' => 'Trims and flashing',
                'description' => 'Trims and flashing',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 15,
                'parent_category' => 'steel',
                'name' => 'Accessories',
                'description' => 'Accessories',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 16,
                'parent_category' => 'steel',
                'name' => 'Buyouts',
                'description' => 'Buyouts',
                'added_by' => 1,
                'updated_by' => null,
            ],
            [
                'id' => 17,
                'parent_category' => 'steel',
                'name' => 'Skids',
                'description' => 'Skids',
                'added_by' => 1,
                'updated_by' => null,
            ],
        ];

        foreach ($categories as $category) {
            ScsCategoryMaterial::firstOrCreate(
                $category
            );
        }
    }
}
