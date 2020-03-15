<?php

namespace Modules\Maintenance\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class MaintenanceDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       // Model::unguard();
       $this->call(SupplierTableSeeder::class);
        $this->call(StorageTableSeeder::class);
        $this->call(ShelveTableSeeder::class);
        $this->call(UnitTableSeeder::class);
        $this->call(TypeTableSeeder::class);
       $this->call(MachineTableSeeder::class);
        $this->call(ItemTableSeeder::class);


        //  $this->call("OthersTableSeeder");
    }
}
