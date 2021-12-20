<?php

namespace Modules\Einvoice\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Modules\Einvoice\Entities\PaymentTerm;

class PaymentTermsTableSeeder extends Seeder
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
        PaymentTerm::truncate();
        Schema::enableForeignKeyConstraints();
        $items=[
            [
                'payment_type_id'=>2,
                'days'=>30,
                'name_ar'=>'آجل 30 يوم',
                'name_en'=>'Credit 30 Days',
                'created_by'=>1
            ],
            [
                'payment_type_id'=>2,
                'days'=>60,
                'name_ar'=>'آجل 60 يوم',
                'name_en'=>'Credit 60 Days',
                'created_by'=>1
            ],
            [
                'payment_type_id'=>2,
                'days'=>90,
                'name_ar'=>'آجل 90 يوم',
                'name_en'=>'Credit 90 Days',
                'created_by'=>1
            ],
            [
                'payment_type_id'=>2,
                'days'=>120,
                'name_ar'=>'آجل 120 يوم',
                'name_en'=>'Credit 120 Days',
                'created_by'=>1
            ],
        ];
        foreach ($items as $item)
            PaymentTerm::create($item);
    }
}
