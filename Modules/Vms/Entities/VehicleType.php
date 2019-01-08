<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;
use Modules\Vms\Entities\VehicleClassification;

class vehicleType extends Model
{
    protected $fillable = ['vehicle_classification_id','vehicle_type_ar','vehicle_type_en','vehicle_profile_pic','added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function vehicleClassification(){
        return $this->belongsTo(VehicleClassification::class);
    }
}
