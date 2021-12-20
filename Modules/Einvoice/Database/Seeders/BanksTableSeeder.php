<?php

namespace Modules\Einvoice\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Modules\Einvoice\Entities\Bank;

class BanksTableSeeder extends Seeder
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
        Bank::truncate();
        Schema::enableForeignKeyConstraints();
        $items=[
            [
                'name_ar'=>'البنك الأهلي السعودي',
                'name_en'=>'SNB',
                'created_by'=>1
            ],
            [
                'name_ar'=>'مصرف الراجحي',
                'name_en'=>'Al Rajhi Bank',
                'created_by'=>1
            ],
            [
                'name_ar'=>'مصرف الانماء',
                'name_en'=>'Alinma Bank',
                'created_by'=>1
            ],
            [
                'name_ar'=>'مجموعة سامبا المالية',
                'name_en'=>'Samba',
                'created_by'=>1
            ],
            [
                'name_ar'=>'بنك الجزيرة',
                'name_en'=>'Bank ALjazira',
                'created_by'=>1
            ],
            [
                'name_ar'=>'بنك البلاد',
                'name_en'=>'Bank Albilad',
                'created_by'=>1
            ],
            [
                'name_ar'=>'بنك الرياض',
                'name_en'=>'Riyad Bank',
                'created_by'=>1
            ],
            [
                'name_ar'=>'البنك السعودي البريطاني ( ساب )',
                'name_en'=>'SABB',
                'created_by'=>1
            ],
            [
                'name_ar'=>' البنك السعودي الفرنسي',
                'name_en'=>'Banque Saudi Fransi',
                'created_by'=>1
            ],
            [
                'name_ar'=>'البنك الاول',
                'name_en'=>'Alawal Bank',
                'created_by'=>1
            ],
            [
                'name_ar'=>'البنك السعودي للأستثمار',
                'name_en'=>'The Saudi Investment Bank',
                'created_by'=>1
            ],
            [
                'name_ar'=>'البنك العربي الوطني',
                'name_en'=>'ANB',
                'created_by'=>1
            ],
            [
                'name_ar'=>'بنك الخليج الدولي',
                'name_en'=>'GIB',
                'created_by'=>1
            ],
        ];
        foreach ($items as $item)
            Bank::create($item);
    }
}
