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
        return $this->belongsTo(MaintenanceStorage::class,'maintenance_storage_id');
    }
}
