<?php

namespace Modules\Maintenance\Entities;

use Modules\Management\Entities\Tax;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class MaintenanceServiceInvoice extends Model
{
//    protected $table = 'maintenance_service_invoices';
use SoftDeletes;
    protected $guarded = [];

    public function issues()
    {
        return $this->hasMany(MaintenanceServiceIssue::class, 'service_invoice_id');
    }
    public function allocations()
    {
        return $this->hasMany(MaintenanceAllocation::class, 'service_invoice_id')->where('s_available_quantity', '<>', '0');
    }

    public function service()
    {
        return $this->belongsTo(MaintenanceServices::class, 'service_id');
  }
    public function PurchaseRequest()
    {
        return $this->belongsTo(MaintenancePurchaseRequest::class, 'request_id');
    }
    public function MaintenanceInvoice()
    {
        return $this->belongsTo(MaintenanceInvoice::class, 's_invoice_id');
    }
//    public function supplier()
//    {
//        return $this->belongsTo(MaintenanceSupplier::class , 'supplier_id');
//    }
    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function serviceTaxes()
    {
        return $this->belongsToMany(Tax::class,'maintenance_service_taxes', 'service_id','tax_id');
    }

}
