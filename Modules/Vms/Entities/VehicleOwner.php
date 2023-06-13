<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class VehicleOwner extends Model
{
    use SoftDeletes;
    protected $fillable = ['vehicle_owner_name_ar', 'vehicle_owner_name_en', 'vehicle_owner_identity', 'added_by','updated_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}
