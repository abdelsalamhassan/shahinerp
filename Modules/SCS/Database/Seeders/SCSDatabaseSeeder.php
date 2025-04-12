<?php
namespace Modules\SCS\Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
class SCSDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        $this->call(CategoryMaterialsSeederTableSeeder::class);
        $this->call(MaterialsSeeder::class);
        // $this->call("OthersTableSeeder");

    }
}
