<?php

namespace Modules\Einvoice\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Einvoice\Entities\NoticeType;

class NoticeTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        NoticeType::truncate();
        NoticeType::create([
            [
                'name_ar'=>'إشعار ضريبي',
                'name_en'=>'Vat Notice',
                'created_by'=>1
            ],
            [
                'name_ar'=>'إشعار ضريبي مبسط',
                'name_en'=>'Simplified Vat Notice',
                'created_by'=>1
            ]
        ]);
        // $this->call("OthersTableSeeder");
    }
}
