<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Vms\Entities\Route;
use Modules\Vms\Entities\Vehicle;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Vms\Entities\VehicleDriver;
use DateTimeInterface;

class Trip extends Model
{
    use SoftDeletes;
   // protected $appends=['plate_number'];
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
        'route_id',
        'updated_by'
    ];

    /* Defineing accessors */
    public function getPlateNumberAttribute(){
        return $this->vehicle_plate_no_en.' '.$this->vehicle_plate_char_en .' - '. $this->vehicle_plate_char_ar.' '.$this->vehicle_plate_no_ar;
        /*if(app()->getLocale() == 'en'){
            return $this->vehicle_plate_no_en.' '.$this->vehicle_plate_char_en;
        }else{
            return $this->vehicle_plate_no_ar.' '.$this->vehicle_plate_char_ar;
        }*/
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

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
