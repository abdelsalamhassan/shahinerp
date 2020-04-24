<?php

namespace Modules\Urgent\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Vms\Entities\VehicleDriver;

class CoronaVacation extends Model
{
    protected $guarded = [];
    public function employee()
    {
        return $this->belongsTo(VehicleDriver::class,'employee_id','id');
    }
}
