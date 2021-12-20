<?php

namespace Modules\Einvoice\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class EinvoiceDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

         $this->call([
             CitiesTableSeeder::class,
             CurrenciesTableSeeder::class,
             BanksTableSeeder::class,
             InvoiceTypesTableSeeder::class,
             PaymentTypesTableSeeder::class,
             PaymentTermsTableSeeder::class,
             IssueTypesTableSeeder::class,
             TransactionTypesTableSeeder::class,
             NoticeTypesTableSeeder::class,
             CreditTypeTableSeeder::class,
         ]);
    }
}
