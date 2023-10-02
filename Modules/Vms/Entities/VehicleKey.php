<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class VehicleKey extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'vehicle_id',
        'key_type_id',
        'quantity',
        'received_by',
        'notes',
        'added_by'
    ];


    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function keyType(){
        return $this->belongsTo(VehicleKeyType::class,'key_type_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function keyHolder()
    {
        return $this->belongsTo(VehicleDriver::class,'received_by');
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
