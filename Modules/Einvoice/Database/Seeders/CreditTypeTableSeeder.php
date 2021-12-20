<?php

namespace Modules\Einvoice\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Modules\Einvoice\Entities\CreditType;

class CreditTypeTableSeeder extends Seeder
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
        CreditType::truncate();
        Schema::enableForeignKeyConstraints();
        $items=[
            [
                'name_ar'=>'مدين',
                'name_en'=>'Debit',
                'created_by'=>1
            ],
            [
                'name_ar'=>'دائن',
                'name_en'=>'Credit',
                'created_by'=>1
            ],
        ];
        foreach ($items as $item)
            CreditType::create($item);
    }
}
