<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class VehicleServiceLocation extends Model
{
    use SoftDeletes;
    protected $fillable = ['vehicle_service_location_ar', 'vehicle_service_location_en', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    /* Defineing accessors */
    public function getLocationNameAttribute(){
        if(app()->getLocale() == 'en'){
            return $this->vehicle_service_location_en;
        }else{
            return $this->vehicle_service_location_ar;
        }
    }
    /* End Of Defineing accessors */
}
