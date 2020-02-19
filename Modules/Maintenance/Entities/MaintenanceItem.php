<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;

class MaintenanceItem extends Model
{
    protected $guarded = [];

    public function shelves()
    {
        return $this->belongsTo(MaintenanceShelve::class);//item can be in many shelve
    }
    public function machines()
    {
        return $this->belongsTo(MaintenanceMachine::class);//item belongs to many machine
    }
    public function users()
    {
        return $this->belongsToMany(User::class);//item belongs to many user
    }
     public function types()
     {
         return $this->belongsTo(MaintenanceType::class);//item can be in many type
     }//
    public function units()
    {
        return $this->belongsTo(MaintenanceUnit::class);//item has many unit
    }

}
