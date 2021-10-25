<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Maintenance\Entities\MaintenanceMachine;

class Factory extends Model
{
    protected $fillable = [];

    public function areas()
    {
        return $this -> hasMany(Area::class , 'factory_id');
    }
    
    public function machines()
    {
        return $this -> hasMany(MaintenanceMachine::class , 'factory_id')->where('type','Machine');
    }

    public function tools()
    {
        return $this -> hasMany(Factory::class , 'factory_id')->where('type','Tool');
    }

    public function toolMachines()
    {
        return $this -> hasMany(MaintenanceMachine::class , 'factory_id');
    }
}
