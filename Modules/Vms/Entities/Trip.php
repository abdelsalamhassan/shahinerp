<?php

namespace Modules\Vms\Entities;

use Modules\Vms\Entities\Routes;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Vms\Entities\VehicleDriver;

class Trip extends Model
{
    protected $fillable = [
        'trip_date',
        'vehicle_driver_id',
        'vehicle_id',
        'total_weight',
        'total_distance',
        'total_cost',
        'notice',
        'route_id',
        'start_location',
        'end_location',
        'vehicle_driver_id',
        'vehicle_id',
        'route_id',
        'start_location',
        'end_location',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
    public function location(){
        return $this->belongsTo(Location::class, 'start_location', 'end_location');
    }
    public function route(){
        return $this->belongsTo(Routes::class);
    }
    public function vehicleDriver(){
        return $this->belongsTo(VehicleDriver::class , 'vehicle_driver_id');
    }
    public function tripItems(){
        return $this->hasMany(TripItem::class ,'trip_id');
    }
    
}
