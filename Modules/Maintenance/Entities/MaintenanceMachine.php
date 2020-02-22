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
//    public function storage()
//    {
//        return $this->hasMany(MaintenanceStorage::class);
//    }
}
