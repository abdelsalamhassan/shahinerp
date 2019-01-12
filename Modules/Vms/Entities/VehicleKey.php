<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class VehicleKey extends Model
{
    protected $fillable = [
        'vehicle_id',
        'key_type_id',
        'received_by',
        'notes',
        'added_by'
    ];

    public function keyType(){
        return $this->belongsTo(VehicleKeyType::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
