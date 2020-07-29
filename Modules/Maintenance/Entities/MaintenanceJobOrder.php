<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use Modules\Vms\Entities\JobOrderWork;

class MaintenanceJobOrder extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'job_order_number',
        'job_order_date',
        'location_id',
        'job_order_problem',
        'inspection_before_work',
        'work_performed',
        'inspection_after_work',
        'added_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    
    public function receivedBy()
    {
        return $this->belongsTo(User::class, 'work_received_by');
    }

    public function maintaenanceManager()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function issueOrder()
    {
        return $this->hasOne(MaintenanceIssueOrder::class, 'type_id')->where('is_saved', true)->where('type', 'maintenancejobOrder');
    }

    public function location()
    {
        return $this->belongsTo(MaintenanceWorkLocation::class, 'location_id');
    }

    public function works()
    {
        return $this->hasMany(JobOrderWork::class, 'type_id')->where('type', 'maintenanceJO');
    }
}
