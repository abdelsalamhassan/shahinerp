<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;

class MaintenanceShelve extends Model
{
    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(MaintenanceItem::class);//need to sure
    }
    public function storages()
    {
        return $this->belongsTo(MaintenanceStorage::class,'maintenance_storage_id');
    }
}
