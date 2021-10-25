<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class MaintenanceServices extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public function purchaseRequestService()
    {
        return $this->hasMany(MaintenancePurchaseRequestService::class ,'service_id');
    }
    public function services()
    {
        return $this->hasMany(MaintenanceServiceInvoice::class, 's_service_id')->where('s_is_approved', 1)->latest();

    }
    public function MaintenanceInvoice()
    {
        return $this->belongsTo(MaintenanceInvoice::class, 'invoice_id');
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'added_by');
    }


}
