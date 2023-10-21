<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceSupplier extends Model
{
    use SoftDeletes ;
    protected $guarded =[];
    protected $appends = ['supplier_name'];
    public function invoices()
    {
        return $this->hasMany(MaintenanceInvoice::class,'supplier_id');
    }
    public function serviceInvoice()
    {
        return $this->hasMany(MaintenanceServiceInvoices::class , 'supplier_id');
    }

    public function getSupplierNameAttribute(){
        if(app()->getLocale() == 'en'){
            return $this->supplier_name_en;
        }else{
            return $this->supplier_name_ar;
        }
    }
}
