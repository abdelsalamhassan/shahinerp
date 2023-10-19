<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class TrafficViolation extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'violation_type_id',
        'violation_number',
        'violation_date',
//        'violation_time',
        'vehicle_id',
        'driver_id',
        'violation_value',
        'violation_notes',
        'is_paid',
        'added_by'
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
    
    public function violationType(){
        return $this->belongsTo(TrafficViolationType::class,'violation_type_id');
    }

    public function vehicle(){
        return $this->belongsTo(Vehicle::class,'vehicle_id');
    }

    public function driver(){
        return $this->belongsTo(VehicleDriver::class,'driver_id');
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}