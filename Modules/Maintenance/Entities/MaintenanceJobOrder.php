<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
// use Modules\VMS\Entities\JobOrderWork;

class maintenanceJobOrder extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'job_order_number',
        'job_order_date',
        'vehicle_id',
        'km_reading',
        'driver_id',
        'job_order_problem',
        'inspection_before_work',
        'work_performed',
        'inspection_after_work',
        'added_by'
    ];


    public function user()
    {
        return $this->belongsTo(User::class,'added_by');
    }

    public function maintaenanceManager()
    {
        return $this->belongsTo(User::class,'closed_by');
    }


    public function issues()
    {
       return $this->hasMany(MaintenanceIssueOrder::class,'type_id')->where('type','maintenancejobOrder');
    }

    public function externalMaintenanceServices()
    {
       return $this->hasMany(MaintenanceService::class,'type_id');
    }

    public function works(){
        return $this->hasMany(JobOrderWork::class,'type_id')->where('type','maintenanceJO');
    }

}
