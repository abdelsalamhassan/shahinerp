<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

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

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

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
