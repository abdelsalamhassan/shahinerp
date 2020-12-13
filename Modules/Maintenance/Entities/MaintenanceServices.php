<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;

class MaintenanceServices extends Model
{
    protected $guarded = [];

    public function purchaseRequestService()
    {
        return $this->hasMany(MaintenancePurchaseRequestService::class ,'service_id');
    }

    public function MaintenanceInvoice()
    {
        return $this->belongsTo(MaintenanceInvoice::class, 'invoice_id');
    }


}
