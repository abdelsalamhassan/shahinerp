<?php

namespace Modules\Management\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Maintenance\Entities\MaintenanceMachine;
use Modules\Production\Entities\Foreman;

class Area extends Model
{
    protected $fillable = [];

    public function factory()
    {
        return $this -> belongsTo(Factory::class , 'factory_id');
    }

    public function machines()
    {
        return $this -> hasMany(MaintenanceMachine::class , 'area_id')->where('type','Machine');
    }

    public function tools()
    {
        return $this -> hasMany(Factory::class , 'area_id')->where('type','Tool');
    }

    public function toolMachines()
    {
        return $this -> hasMany(MaintenanceMachine::class , 'area_id');
    }
  
    public function foremen()
    {
        return $this -> belongsToMany(User::class , 'maintenance_area_foremen');

    }

    public function productionForemen(){
        return $this->hasMany(Foreman::class);
    }
}
