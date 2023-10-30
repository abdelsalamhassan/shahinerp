<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use Modules\Vms\Entities\VehicleClassification;
use DateTimeInterface;


class VehicleType extends Model
{
    use SoftDeletes;
    protected $fillable = ['vehicle_classification_id','vehicle_type_ar','vehicle_type_en','vehicle_profile_pic','added_by'];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function vehicleClassification(){
        return $this->belongsTo(VehicleClassification::class,'vehicle_classification_id');
    }

    /* Defineing accessors */
    public function getTypeNameAttribute(){
        if(app()->getLocale() == 'en'){
            return $this->vehicle_type_en;
        }else{
            return $this->vehicle_type_ar;
        }
    }
    /* End Of Defineing accessors */
}