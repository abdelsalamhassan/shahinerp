<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class VehicleAccessory extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'vehicle_id',
        'accessory_type_id',
        'quantity',
        'notes',
        'added_by'
    ];

    public function accessoryType(){
        return $this->belongsTo(VehicleAccessoryType::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
