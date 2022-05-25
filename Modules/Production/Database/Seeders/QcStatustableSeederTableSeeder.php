<?php

namespace Modules\Production\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;
use Modules\Production\Entities\QcStatus;

class QcStatustableSeederTableSeeder extends Seeder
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
        QcStatus::truncate();
        Schema::enableForeignKeyConstraints();
        // $this->call("OthersTableSeeder");
        $statuses=[
            [
                'status_name_ar'=>'Accept ',
                'status_name_en'=>'موافقه',
                'created_by'=>1
            ],
            [
                'status_name_ar'=>'Reject ',
                'status_name_en'=>'رفض',
                'created_by'=>1
            ],
            [
                'status_name_ar'=>'In Hold ',
                'status_name_en'=>'قيد الأنتظار',
                'created_by'=>1
            ],
            [
                'status_name_ar'=>'ReWork ',
                'status_name_en'=>'إعادة ',
                'created_by'=>1
            ],
           
        ];
        foreach ($statuses as $status)
        QcStatus::create($status);
    }
}
