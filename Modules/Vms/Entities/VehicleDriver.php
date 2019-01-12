<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Vms\Entities\Vehicle;
use Modules\Management\Entities\User;

class VehicleDriver extends Model
{
    protected $fillable = ['employee_id','employee_name_ar','employee_name_en','employee_mobile_number','added_by'];

    public function vehicle(){
        return $this->belongsTo(Vehicle::class);
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
//    protected $table = "vehicle_drivers";
}
