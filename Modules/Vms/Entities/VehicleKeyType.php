<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Vms\Entities\VehicleKey;
use Modules\Management\Entities\User;
use DateTimeInterface;

class VehicleKeyType extends Model
{
    use SoftDeletes;
    protected $fillable = ['key_type_ar','key_type_en','added_by'];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function keys(){
        return $this->hasMany(VehicleKey::class);
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}