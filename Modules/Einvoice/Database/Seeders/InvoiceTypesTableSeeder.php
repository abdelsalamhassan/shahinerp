<?php

namespace Modules\Einvoice\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Modules\Einvoice\Entities\InvoiceType;

class InvoiceTypesTableSeeder extends Seeder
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
        InvoiceType::truncate();
        Schema::enableForeignKeyConstraints();
        $items=[
            [
                'name_ar'=>'فاتورة ضريبية',
                'name_en'=>'Vat Invoice',
                'created_by'=>1
            ],
            [
                'name_ar'=>'فاتورة ضريبية مبسطة',
                'name_en'=>'Simplified Vat Invoice',
                'created_by'=>1
            ]
        ];
        foreach ($items as $item)
            InvoiceType::create($item);
    }
}
