<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Vms\Entities\VehicleAccessory;
use Modules\Management\Entities\User;

class VehicleAccessoryType extends Model
{
    use SoftDeletes;
    protected $fillable = ['accessory_type_ar','accessory_type_en','added_by'];

    public function accessories(){
        return $this->hasMany(VehicleAccessory::class);
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
