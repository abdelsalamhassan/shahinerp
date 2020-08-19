<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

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

    public function machine_users()
    {
        return $this->belongsToMany(User::class, 'maintenance_user_machines');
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
