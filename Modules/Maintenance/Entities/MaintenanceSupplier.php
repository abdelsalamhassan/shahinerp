<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceSupplier extends Model
{
    use SoftDeletes ; 
    protected $guarded =[];

    public function invoices()
    {
        return $this->hasMany(MaintenanceInvoice::class,'supplier_id');
    }
    public function serviceInvoice()
    {
        return $this->hasMany(MaintenanceServiceInvoices::class , 'supplier_id');
    }
}
