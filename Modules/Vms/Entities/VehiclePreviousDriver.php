<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class VehiclePreviousDriver extends Model
{
    protected $fillable = [
        'vehicle_id',
        'driver_id',
        'added_by'
    ];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
