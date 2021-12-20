<?php

namespace Modules\Einvoice\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Modules\Einvoice\Entities\TransactionType;

class TransactionTypesTableSeeder extends Seeder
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
        TransactionType::truncate();
        Schema::enableForeignKeyConstraints();
        $items=[
            [
                'name_ar'=>'فاتورة توريد مفترض',
                'name_en'=>'Nominal invoice transaction',
                'created_by'=>1
            ],
            [
                'name_ar'=>'فاتورة تصدير سلع أو خدمات',
                'name_en'=>'Exports invoice transaction',
                'created_by'=>1
            ],
            [
                'name_ar'=>'ملخص فاتورة',
                'name_en'=>' Summary invoice transaction',
                'created_by'=>1
            ],
        ];
        foreach ($items as $item)
            TransactionType::create($item);
    }
}
