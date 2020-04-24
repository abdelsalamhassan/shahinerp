<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class MaintenanceItem extends Model
{
    protected $guarded = [];

    public function shelves()
    {
        return $this->belongsTo(MaintenanceShelve::class,'maintenance_shelve_id');//item can be in many shelve
    }
    public function machines()
    {
        return $this->belongsTo(MaintenanceMachine::class,'maintenance_machine_id');//item belongs to many machine
    }
    public function users(){

        return $this->belongsTo(User::class,'added_by');
    }

     public function types()
     {
         return $this->belongsTo(MaintenanceType::class,'maintenance_type_id');//item can be in many type
     }//
    public function units()
    {
        return $this->belongsTo(MaintenanceUnit::class,'maintenance_unit_id');//item has many unit
    }

    public function itemPrimaryUnit()
    {
        return $this->belongsTo(MaintenanceUnit::class,'item_primary_unit_id');
    }
    public function itemSecondaryUnit()
    {
        return $this->belongsTo(MaintenanceUnit::class,'item_secondary_unit_id');
    }
    public function entries()
    {
        return $this->hasMany(MaintenanceEntry::class,'item_id');
    }

}
