<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class VehicleMaintenanceJobOrder extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'job_order_number',
        'job_order_date',
        'vehicle_id',
        'km_reading',
        'driver_id',
        'job_order_notes',
        'added_by'
    ];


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
//        return $this->hasMany(StoreItemIssue::class,'job_order_id');

        return $this->morphMany('Modules\Vms\Entities\StoreItemIssue', 'issued_for');
    }

    public function externalMaintenanceServices()
    {
//        return $this->hasMany(VehicleMaintenanceService::class,'job_order_id');
        return $this->morphMany('Modules\Vms\Entities\VehicleMaintenanceService', 'is_for');
    }
}
