<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class Authorization extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'vehicle_id',
        'driver_id',
        'start_date',
        'end_date',
        'is_international',
        'notes',
        'is_cancelled',
        'cancelled_by',
        'cancelled_at',
        'added_by'
    ];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function vehicle(){
        return $this->belongsTo(Vehicle::class,'vehicle_id')->withTrashed();
    }

    public function driver(){
        return $this->belongsTo(VehicleDriver::class,'driver_id');
    }
}
