<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use Modules\Vms\Entities\VehicleModel;

class VehicleTrademark extends Model
{
    use SoftDeletes;
    protected $fillable = ['vehicle_trademark_ar','vehicle_trademark_en','added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function models(){
        return $this->hasMany(VehicleModel::class);
    }
}
