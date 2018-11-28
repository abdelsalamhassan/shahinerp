<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class vehicleOwnershipStatus extends Model
{
    protected $fillable = ['vehicle_ownership_status_ar','vehicle_ownership_status_en','added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
