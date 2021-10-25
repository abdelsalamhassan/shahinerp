<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;


class MaintenanceAllocation extends Model
{
        use SoftDeletes;

    protected $fillable = [
        'entry_id',
        'request_id',
        'available_secondary_quantity',
        'available_primary_quantity',
        'allocated_by',
    ];

    public function entry()
    {
        return $this->belongsTo(MaintenanceEntry::class, 'entry_id');
    }
    public function service()
    {
        return $this->belongsTo(MaintenanceServiceInvoice::class, 'service_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'allocated_by');
    }

    public function maintenanceRequest()
    {
        return $this->belongsTo(MaintenanceRequest::class, 'request_id');
    }

    public function transactions()
    {
        return $this->hasMany(MaintenanceAllocationTransaction::class,'allocation_id');
    }
}

