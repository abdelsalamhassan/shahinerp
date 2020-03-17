<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class VehicleMaintenanceCard extends Model
{
    use SoftDeletes;
    protected $fillable = [];


    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function workshopManager(){
        return $this->belongsTo(User::class,'closed_by');
    }

    public function vehicle(){
        return $this->belongsTo(Vehicle::class,'vehicle_id');
    }

    public function driver(){
        return $this->belongsTo(VehicleDriver::class,'driver_id');
    }

    public function issues()
    {
        return $this->hasMany(StoreItemIssue::class,'maintenance_card_id');
    }

    public function services()
    {
        return $this->hasMany(VehicleMaintenanceService::class,'maintenance_card_id');
    }
}
