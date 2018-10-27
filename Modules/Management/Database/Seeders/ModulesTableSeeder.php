<?php

namespace Modules\Management\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\support\facades\DB;

class ModulesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        // $this->call("OthersTableSeeder");

        DB::table('modules')->insert([
            'module_name'=>'Management',
            'module_desc'=>'System Management',
            'module_icon_class'=>'fa-gears'
        ]);
    }
}
