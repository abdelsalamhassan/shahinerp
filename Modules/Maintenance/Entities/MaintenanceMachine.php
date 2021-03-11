<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;
use Modules\Management\Entities\Factory;
use Modules\Management\Entities\Area;
use Illuminate\Database\Eloquent\SoftDeletes;


class MaintenanceMachine extends Model
{
    use SoftDeletes ; 
    protected $guarded = [];

    public function serviceIssue()
    {
        return $this->belongsTo(MaintenanceServiceIssue::class,'service_invoice_id');
    }

    public function items()
    {
        return $this->hasMany(MaintenanceItem::class);
    }


    public function machine_users()
    {
        return $this->belongsToMany(User::class, 'maintenance_user_machines');
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class, 'maintenance_machine_id');
    }

    public function manufacturer()
    {
        return $this->hasOne(MachineManufacturer::class);
    }

    public function workLocation()
    {
        return $this->belongsTo(MaintenanceWorkLocation::class,'maintenance_work_location_id');
    }

    public function factory()
    {
        return $this->belongsTo(Factory::class,'factory_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class,'area_id');
    }

    public function purchaseService()
    {
        return $this->hasMany(MaintenancePurchaseRequestService::class , 'machine_id');
    }

    public function invoiceService()
    {
        return $this->hasMany(MaintenanceServiceInvoices::class , 'maintenance_machine_id');
    }

}
