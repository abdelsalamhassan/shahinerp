<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class MaintenanceShelve extends Model
{
    use SoftDeletes ; 
    protected $guarded = [];

    public function entries()
    {
        return $this->hasMany(MaintenanceEntry::class , 'shelve_id');
    }
    public function storages()
    {
        return $this->belongsTo(MaintenanceStorage::class, 'maintenance_storage_id');
    }

}
