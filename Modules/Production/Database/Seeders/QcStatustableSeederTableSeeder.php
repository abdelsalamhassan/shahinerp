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
                'id'            =>1,
                'status_name_ar'=>'موافقه ',
                'status_name_en'=>' Accept',
                'created_by'    =>1
            ],
            [
                'id'            =>2,
                'status_name_ar'=>'رفض',
                'status_name_en'=>'Reject ',
                'created_by'    =>1
            ],
            [
                'id'            =>3,
                'status_name_ar'=>'قيد الأنتظار',
                'status_name_en'=>'In Hold ',
                'created_by'    =>1
            ],
            [
                'id'            =>4,
                'status_name_ar'=>'إعادة ',
                'status_name_en'=>'ReWork ',
                'created_by'    =>1
            ],

        ];
        foreach ($statuses as $status)
        QcStatus::create($status);
    }
}
