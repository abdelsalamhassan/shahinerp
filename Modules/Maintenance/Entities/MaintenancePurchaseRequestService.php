<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;


class MaintenancePurchaseRequestService extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function purchaseRequest()
    {
        return $this->belongsTo(MaintenancePurchaseRequest::class, 'request_id');
    }

    public function services()
    {
        return $this->belongsTo(MaintenanceServices::class , 'service_id');
    }

    public function machines()
    {
        return $this->belongsTo(MaintenanceMachine::class , 'machine_id');
    }
    public function serviceInvoice()
    {
        return $this->hasMany(MaintenanceServiceInvoice::class, 'service_id','service_id')->whereHas('MaintenanceInvoice', function ($query) {
            $query->where('is_finance_approved', 1);
        })->orderBy("id", "desc")->take(3);
    }


}
