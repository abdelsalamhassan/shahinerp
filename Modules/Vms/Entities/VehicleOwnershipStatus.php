<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class VehicleOwnershipStatus extends Model
{
    use SoftDeletes;
    protected $fillable = ['vehicle_ownership_status_ar','vehicle_ownership_status_en','added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
