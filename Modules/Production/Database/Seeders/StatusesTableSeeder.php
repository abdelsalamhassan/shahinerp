<?php

namespace Modules\Production\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Modules\Production\Entities\status;

class StatusesTableSeeder extends Seeder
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
        status::truncate();
        Schema::enableForeignKeyConstraints();
        $statuses = [
          ['id'=>1,'name'=>'Fit-Up'],
          ['id'=>2,'name'=>'Welding'],
          ['id'=>3,'name'=>'Galvanization'],
          ['id'=>4,'name'=>'Painting'],
          ['id'=>5,'name'=>'Shipping'],
          ['id'=>6,'name'=>'Delivery'],
          ['id'=>7,'name'=>'Delivered'],
        ];
        foreach ($statuses as $status){
            status::create($status);
        }
        // $this->call("OthersTableSeeder");
    }
}
