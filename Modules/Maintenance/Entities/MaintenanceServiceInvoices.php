<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;

class MaintenanceServiceInvoices extends Model
{
    protected $guarded = [];

    public function invoiceItems()
    {
        return $this->hasMany(MaintenanceServiceItems::class,'maintenance_service_invoice_id');
    }

    public function service()
    {
        return $this->belongsTo(MaintenanceServices::class , 'maintenance_service_id');
    }
    public function supplier()
    {
        return $this->belongsTo(MaintenanceSupplier::class , 'supplier_id');
    }
}
