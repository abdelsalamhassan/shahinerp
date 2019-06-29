<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class VehicleOwner extends Model
{
    use SoftDeletes;
    protected $fillable = ['vehicle_owner_name_ar', 'vehicle_owner_name_en', 'vehicle_owner_identity', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
