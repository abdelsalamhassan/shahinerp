<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceServiceIssue extends Model
{
    use SoftDeletes;
    protected $fillable = [];


    public function serviceInvoice()
    {
        return $this->belongsTo(MaintenanceServiceInvoice::class, 'service_invoice_id');
    }
    public function issueOrder()
    {
        return $this->belongsTo(MaintenanceIssueOrder::class, 'issue_order_id');
    }
    public function service()
    {
        return $this->belongsTo(MaintenanceServices::class, 'service_id');
    }
    public function machine()
    {
        return $this->hasMany(MaintenanceMachine::class, 'maintenance_machine_id');
    }

//    public function receivedBy()
//    {
//        return $this->belongsTo(Employee::class, 'received_by');
//    }

}