<?php

namespace Modules\Einvoice\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Modules\Einvoice\Entities\PaymentType;

class PaymentTypesTableSeeder extends Seeder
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
        PaymentType::truncate();
        Schema::enableForeignKeyConstraints();
        $items=[
            [
                'name_ar'=>'نقدى',
                'name_en'=>'Cash',
                'created_by'=>1
            ],
            [
                'name_ar'=>'آجل',
                'name_en'=>'Credit',
                'created_by'=>1
            ],
            [
                'name_ar'=>'تحويل بنكى',
                'name_en'=>'Bank Account Transfer',
                'created_by'=>1
            ],
            [
                'name_ar'=>'بطاقة إئتمانية',
                'name_en'=>'Credit Card',
                'created_by'=>1
            ],
        ];
        foreach ($items as $item)
            PaymentType::create($item);
    }
}
