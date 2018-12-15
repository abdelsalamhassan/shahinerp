<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class vehicleType extends Model
{
    protected $fillable = ['vehicle_type_ar','vehicle_type_en','vehicle_profile_pic','added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
