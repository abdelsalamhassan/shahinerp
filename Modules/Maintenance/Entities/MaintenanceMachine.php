<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;

class MaintenanceMachine extends Model
{
    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(MaintenanceItem::class);
    }

    public function storages()
    {
        return $this->belongsTo(MaintenanceStorage::class, 'maintenance_storage_id');
    }

    public function userMachine()
    {
        return $this->belongsTo(MaintenanceUserMachine::class, 'maintenance_user_machine_id');
    }

    public function maintenance_request()
    {
        return $this->hasMany(MaintenanceRequest::class, 'maintenance_request_id', 'id');
    }

    public function manufacturer()
    {
        return $this->hasOne(MachineManufacturer::class);
    }
    public function workLocation()
    {
        return $this->belongsTo(MaintenanceWorkLocation::class,'maintenance_work_location_id');
    }
}
