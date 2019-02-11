<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class VehicleValue extends Model
{
    protected $fillable = ['vehicle_id', 'evaluation_year', 'evaluation_amount', 'added_by'];

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }
}
