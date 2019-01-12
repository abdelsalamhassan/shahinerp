<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class VehicleServiceLocation extends Model
{
    protected $fillable = ['vehicle_service_location_ar', 'vehicle_service_location_en', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
