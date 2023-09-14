<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class VehicleOwner extends Model
{
    use SoftDeletes;
    protected $fillable = ['vehicle_owner_name_ar', 'vehicle_owner_name_en', 'vehicle_owner_identity', 'added_by','updated_by'];
    protected $appends=['vehicle_owner'];


    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function getVehicleOwnerAttribute(){
       // return $this->vehicle_plate_no_en.' '.$this->vehicle_plate_char_en .' - '. $this->vehicle_plate_char_ar.' '.$this->vehicle_plate_no_ar;
        if(app()->getLocale() == 'en'){
            return $this->vehicle_owner_name_en.' - '.$this->vehicle_owner_identity;
        }else{
            return $this->vehicle_owner_name_ar.' - '.$this->vehicle_owner_identity;
        }
    }
}