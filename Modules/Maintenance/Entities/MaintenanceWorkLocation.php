<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class MaintenanceWorkLocation extends Model
{
    use SoftDeletes ; 
    protected $fillable = [];
    protected $table ='maintenance_work_locations';


    public function machines()
    {
        return $this->hasMany(MaintenanceMachine::class,'maintenance_work_location_id');
    }
}
