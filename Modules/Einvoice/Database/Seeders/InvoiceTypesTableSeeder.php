<?php

namespace Modules\Einvoice\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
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
        InvoiceType::truncate();
        InvoiceType::create([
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
        ]);
        // $this->call("OthersTableSeeder");
    }
}
