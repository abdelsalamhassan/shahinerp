<?php

namespace Modules\Vms\Entities;

use function ltrim;
use function str_pad;
use const STR_PAD_LEFT;
use Modules\Vms\Entities\Trip;
use Modules\Vms\Entities\Vehicle;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Production\Entities\Delivery;
use Illuminate\Database\Eloquent\SoftDeletes;
use DateTimeInterface;


class VehicleDriver extends Model
{
    use SoftDeletes;
    protected $fillable = ['employee_id','employee_name_ar','employee_name_en','employee_mobile_number','employee_identity','added_by'];
    protected $appends = ['employee_name'];


    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function trips(){
        return $this->hasMany(Trip::class ,'vehicle_driver_id');
    }
    public function vehicle(){
        return $this->belongsTo(Vehicle::class);
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    /* Defineing accessors */
    public function getEmployeeNameAttribute(){
        if(app()->getLocale() == 'en'){
            //return $this->employee_name_en;
            return $this->employee_name_en.'-'.$this->employee_id;
        }else{
            //return $this->employee_name_ar;
            return $this->employee_id.'-'. $this->employee_name_ar;
        }
       // return $this->employee_name_en.' '.$this->employee_id .' - '. $this->employee_name_ar.' '.$this->employee_id;
    }
    /* End Of Defineing accessors */

   /* public function getEmployeeIdAttribute($value)
    {
        return str_pad($value,10,"0",STR_PAD_LEFT);
    }
    public function setEmployeeIdAttribute($value)
    {
        $this->attributes['employee_id'] = ltrim($value,'0');
    }*/
//    protected $table = "vehicle_drivers";


public function delivery()
{    
    return $this->hasMany(Delivery::class);
}

}