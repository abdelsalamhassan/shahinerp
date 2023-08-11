<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use Modules\Vms\Entities\VehicleTrademark;
use DateTimeInterface;

class VehicleModel extends Model
{
    use SoftDeletes;
    protected $fillable = ['vehicle_trademark_id','vehicle_model_ar','vehicle_model_en','vehicle_id','added_by'];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }


    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function tradeMark(){
        return $this->belongsTo(VehicleTrademark::class,'vehicle_trademark_id');
    }

    public function vehicles(){
        return $this->hasMany(Vehicle::class);
    }

    /* Defineing accessors */
    public function getModelNameAttribute(){
        if(app()->getLocale() == 'en'){
            return $this->vehicle_model_en;
        }else{
            return $this->vehicle_model_ar;
        }
    }
    /* End Of Defineing accessors */
}