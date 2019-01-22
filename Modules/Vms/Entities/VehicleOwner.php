<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class VehicleOwner extends Model
{
    protected $fillable = ['vehicle_owner_name_ar', 'vehicle_owner_name_en', 'vehicle_owner_identity', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
