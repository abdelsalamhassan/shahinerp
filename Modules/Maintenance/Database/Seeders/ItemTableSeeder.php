<?php

namespace Modules\Maintenance\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Maintenance\Entities\MaintenanceItem;

class ItemTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Model::unguard();
$count = 50 ;
factory(MaintenanceItem::class,$count)->create();
        // $this->call("OthersTableSeeder");
    }
}
