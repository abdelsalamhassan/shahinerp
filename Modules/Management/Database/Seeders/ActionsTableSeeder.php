<?php

namespace Modules\Management\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\support\facades\DB;

class ActionsTableSeeder extends Seeder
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
        DB::table('actions')->insert([
            ['action_name'=>'Create'],
            ['action_name'=>'Read'],
            ['action_name'=>'Update'],
            ['action_name'=>'Delete']
        ]);
    }
}
