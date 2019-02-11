<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class VehicleInsuranceType extends Model
{
    protected $fillable = ['vehicle_insurance_type_ar', 'vehicle_insurance_type_en', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
