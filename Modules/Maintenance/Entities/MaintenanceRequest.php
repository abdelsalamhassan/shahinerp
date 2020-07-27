<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
// use Modules\VMS\Entities\JobOrderWork;


class MaintenanceRequest extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function users()
    {
        return $this->belongsTo(User::class , 'added_by');
    }
    public function machine()
    {
       return $this->belongsTo(MaintenanceMachine::class , 'maintenance_machine_id' );
    }

    public function works()
    {
        return $this->hasMany(JobOrderWork::class,'type_id')->where('type','maintenanceMR');
    }
}
