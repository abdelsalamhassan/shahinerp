<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use function ltrim;
use Modules\Vms\Entities\Vehicle;
use Modules\Management\Entities\User;
use function str_pad;
use const STR_PAD_LEFT;

class VehicleDriver extends Model
{
    use SoftDeletes;
    protected $fillable = ['employee_id','employee_name_ar','employee_name_en','employee_mobile_number','employee_identity','added_by'];

    public function vehicle(){
        return $this->belongsTo(Vehicle::class);
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

   /* public function getEmployeeIdAttribute($value)
    {
        return str_pad($value,10,"0",STR_PAD_LEFT);
    }
    public function setEmployeeIdAttribute($value)
    {
        $this->attributes['employee_id'] = ltrim($value,'0');
    }*/
//    protected $table = "vehicle_drivers";
}
