<?php

namespace Modules\Production\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Production\Database\Seeders\QcStatustableSeederTableSeeder;

class ProductionDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->call(StatusesTableSeeder::class);
        $this->call(QcStatustableSeederTableSeeder::class);
    }
}
