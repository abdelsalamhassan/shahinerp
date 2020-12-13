<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;

class MaintenanceServiceItems extends Model
{
    protected $guarded = [];

    public function serviceInvoice()
    {
        return $this->belongsTo(MaintenanceServiceInvoices::class , 'maintenance_service_invoice_id');
    }

}
