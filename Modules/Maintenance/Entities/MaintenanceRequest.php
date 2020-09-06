<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use Modules\Vms\Entities\JobOrderWork;



class MaintenanceRequest extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function formanCreator()
    {
        return $this->belongsTo(User::class , 'added_by');
    }

    public function maintenanceLabor()
    {
        return $this->belongsTo(User::class , 'accepted_by');
    }

    public function formanReceiver()
    {
        return $this->belongsTo(User::class , 'received_by');
    }

    public function maintenanceEngineer()
    {
        return $this->belongsTo(User::class , 'finished_by');
    }

    public function productionEngineer()
    {
        return $this->belongsTo(User::class , 'reopen_by');
    }

    public function maintaenanceSystemManager()
    {
        return $this->belongsTo(User::class , 'closed_by');
    }

    public function machine()
    {
       return $this->belongsTo(MaintenanceMachine::class , 'maintenance_machine_id' );
    }

    public function works()
    {
        return $this->hasMany(JobOrderWork::class,'type_id')->where('type','maintenanceMR');
    }
    
    public function issueOrder()
    {
        return $this->hasOne(MaintenanceIssueOrder::class, 'type_id')->where('type', 'maintenanceRequest');
    }
}
