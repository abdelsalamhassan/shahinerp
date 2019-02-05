<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;

class VehicleUpdate extends Model
{
    protected $fillable = ['vehicle_id','modified_attribute','old_value','new_value','modified_by','old_reference','new_reference'];
}
