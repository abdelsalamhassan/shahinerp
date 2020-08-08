<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;

class MaintenanceWorkLocation extends Model
{
    protected $fillable = [];
    protected $table ='maintenance_work_locations';


    public function machines()
    {
        return $this->hasMany(MaintenanceMachine::class,'maintenance_machine_id');
    }
}
