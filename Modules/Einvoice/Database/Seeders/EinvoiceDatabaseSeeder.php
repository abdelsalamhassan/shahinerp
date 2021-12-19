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
             PaymentTypesTableSeeder::class,
             PaymentTermsTableSeeder::class,
             InvoiceTypesTableSeeder::class,
             IssueTypesTableSeeder::class,
             TransactionTypesTableSeeder::class,
             NoticeTypesTableSeeder::class
         ]);
    }
}
