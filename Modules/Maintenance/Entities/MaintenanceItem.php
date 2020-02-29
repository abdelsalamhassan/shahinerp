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
        return $this->belongsToMany(User::class,'added_by');
    }

     public function types()
     {
         return $this->belongsTo(MaintenanceType::class,'maintenance_type_id');//item can be in many type
     }//
    public function units()
    {
        return $this->belongsTo(MaintenanceUnit::class,'maintenance_unit_id');//item has many unit
    }

}
