<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
		Schema::defaultStringLength(191);
        Relation::morphMap([
            'Vehicle'   => 'Modules\Vms\Entities\Vehicle',
            'JobOrder'  => 'Modules\Vms\Entities\VehicleMaintenanceJobOrder',
            'Company'   => 'Modules\Einvoice\Entities\Company',
            'Customer'  => 'Modules\Einvoice\Entities\Customer',
            'Service'   => 'Modules\Einvoice\Entities\Service',
            'Product'   => 'Modules\Einvoice\Entities\Product',
            'Invoice'   => 'Modules\Einvoice\Entities\Invoice',
            'Notice'    => 'Modules\Einvoice\Entities\Notice',
            'InvoiceMail'    => 'Modules\Einvoice\Entities\InvoiceMail',
        ]);

    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
           if (!defined('ROOT_INVOICE_PATH_TEMPLATES')) {
                define('ROOT_INVOICE_PATH_TEMPLATES', base_path('Modules/Einvoice/Http/Services/templates'));
            }
    }
}
