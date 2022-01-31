<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Vms\Entities\Route;
use Modules\Vms\Entities\Vehicle;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Vms\Entities\VehicleDriver;

class Trip extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'trip_date',
        'vehicle_driver_id',
        'vehicle_id',
        'total_weight',
        'total_cost',
        'notice',
        'route_id',
        'start_location',
        'end_location',
        'vehicle_driver_id',
        'vehicle_id',
        'saved_by',
        'route_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
    public function tripSavedBy()
    {
        return $this->belongsTo(User::class, 'saved_by');
    }

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function vehicleDriver()
    {
        return $this->belongsTo(VehicleDriver::class, 'vehicle_driver_id');
    }
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function tripItems()
    {
        return $this->hasMany(TripItem::class, 'trip_id');
    }

}
