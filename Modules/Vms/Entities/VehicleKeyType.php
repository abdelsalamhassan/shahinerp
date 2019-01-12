<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Vms\Entities\VehicleKey;
use Modules\Management\Entities\User;

class VehicleKeyType extends Model
{
    protected $fillable = ['key_type_ar','key_type_en','added_by'];

    public function keys(){
        return $this->hasMany(VehicleKey::class);
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
