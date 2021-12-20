<?php

namespace Modules\Einvoice\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Modules\Einvoice\Entities\Currency;

class CurrenciesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        Schema::disableForeignKeyConstraints();
        Currency::truncate();
        Schema::enableForeignKeyConstraints();
        $items = [
            [
                'code_ar'=>'ريال',
                'code_en'=>'SAR',
                'name_ar'=>'ريال سعودى',
                'name_en'=>'Saudi Riyal',
                'is_default'=>true,
                'created_by'=>1
            ],
            [
                'code_ar'=>'دولار',
                'code_en'=>'USD',
                'name_ar'=>'دولار أمريكى',
                'name_en'=>'United States Dollar',
                'is_default'=>false,
                'created_by'=>1
            ],
            [
                'code_ar'=>'دينار',
                'code_en'=>'KWD',
                'name_ar'=>'دينار كويتي',
                'name_en'=>'Kuwait Dinar',
                'is_default'=>false,
                'created_by'=>1
            ],
            [
                'code_ar'=>'دينار',
                'code_en'=>'JOD',
                'name_ar'=>'دينار أردنى',
                'name_en'=>'Jordanian Dinar',
                'is_default'=>false,
                'created_by'=>1
            ],
            [
                'code_ar'=>'دينار',
                'code_en'=>'BHD',
                'name_ar'=>'دينار بحرينى',
                'name_en'=>'Bahrain Dinar',
                'is_default'=>false,
                'created_by'=>1
            ],
            [
                'code_ar'=>'درهم',
                'code_en'=>'AED',
                'name_ar'=>'درهم إماراتى',
                'name_en'=>'Arab Emirates Dirham',
                'is_default'=>false,
                'created_by'=>1
            ],
        ];
        foreach ($items as $item)
        Currency::create($item);
    }
}
