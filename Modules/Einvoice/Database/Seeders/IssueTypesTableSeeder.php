<?php

namespace Modules\Einvoice\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Modules\Einvoice\Entities\IssueType;

class IssueTypesTableSeeder extends Seeder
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
        IssueType::truncate();
        Schema::enableForeignKeyConstraints();
        $items=[
            [
                'name_ar'=>'صادرة من العميل نيابة عن المورد',
                'name_en'=>' Self-billed invoice transaction',
                'created_by'=>1
            ],
            [
                'name_ar'=>'صادرة من قبل طرف ثالث',
                'name_en'=>'3rd Party invoice transaction',
                'created_by'=>1
            ],
        ];
        foreach ($items as $item)
            IssueType::create($item);
    }
}
