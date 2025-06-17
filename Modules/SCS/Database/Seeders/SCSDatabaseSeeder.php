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
/******  To Run Seeder For Only This Module ****/
/******     php artisan module:seed SCS     ***/

//        $this->call(CategoryMaterialsSeederTableSeeder::class);
//        $this->call(MaterialsSeeder::class);
//        $this->call(WebPlatesSeeder::class);
//        $this->call(FlangesSeederTableSeeder::class);
//        $this->call(HeavyPlatesSeederTableSeeder::class);
//        $this->call(BoltsTableSeeder::class);
//        $this->call(HrAnglesTableSeeder::class);
//        $this->call(AnchorBoltsTableSeeder::class);
//        $this->call(HRChannelsTableSeeder::class);
//        $this->call(HRTubesTableSeeder::class);
//        $this->call(HRPipesTableSeeder::class);
//        $this->call(CFZSectionsTableSeeder::class);
//        $this->call(CFCSectionsTableSeeder::class);
//        $this->call(SingleSkinSheetingPlainGalvTableSeeder::class);
//        $this->call(TrimsFlashingTableSeeder::class);
//        $this->call(SingleSkinSheetingClrTableSeeder::class);
//        $this->call(AcessoriesTableSeeder::class);
        $this->call(BuyoutsTableSeeder::class);
        // $this->call("OthersTableSeeder");

    }
}
