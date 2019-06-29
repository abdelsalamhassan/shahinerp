<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use Modules\Vms\Entities\VehicleType;

class VehicleClassification extends Model
{
    use SoftDeletes;
    protected $fillable = ['vehicle_classification_ar', 'vehicle_classification_en', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function vehicleTypes(){
        return $this->hasMany(VehicleType::class);
    }
}
