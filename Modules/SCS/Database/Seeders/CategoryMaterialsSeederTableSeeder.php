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
            ['name' => 'Web Plates', 'description' => 'Materials for web plates', 'added_by' => 1],
            ['name' => 'Flanges', 'description' => 'Materials for flanges', 'added_by' => 1],
            ['name' => 'Heavy Plates', 'description' => 'Heavy plate materials', 'added_by' => 1],
            ['name' => 'Connection Bolts', 'description' => 'Bolts for connections', 'added_by' => 1],
            ['name' => 'Single Skin Sheeting', 'description' => 'Single skin sheeting materials', 'added_by' => 1],
        ];

        foreach ($categories as $category) {
            ScsCategoryMaterial::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
