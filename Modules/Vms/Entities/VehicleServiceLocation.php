<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class VehicleServiceLocation extends Model
{
    use SoftDeletes;
    protected $fillable = ['vehicle_service_location_ar', 'vehicle_service_location_en', 'added_by','updated_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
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
