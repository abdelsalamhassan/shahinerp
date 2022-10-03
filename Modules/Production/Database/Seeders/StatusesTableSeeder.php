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
            ['id'=>1,'name'=>'Preparation'],
            ['id'=>2,'name'=>'Fit-Up'],
            ['id'=>3,'name'=>'Welding'],
            ['id'=>4,'name'=>'Galvanization'],
            ['id'=>5,'name'=>'Painting'],

            ['id'=>6,'name'=>'Packing'],
            ['id'=>7,'name'=>'Storing'],

            ['id'=>8,'name'=>'Shipping'], //6
            ['id'=>9,'name'=>'Delivery'],//7
            ['id'=>10,'name'=>'Delivered'],//8
        ];
        foreach ($statuses as $status){
            status::create($status);
        }
        // $this->call("OthersTableSeeder");
    }
}
