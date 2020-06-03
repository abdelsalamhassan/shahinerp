<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
 

class MaintenanceAllocationTransaction extends Model
{
        use SoftDeletes;

    protected $fillable = [
        'allocation_id',
        'deallocate_by',
        'available_secondary_quantity',
        'available_primary_quantity'
    ];

    
    public function user()
    {
        return $this->belongsTo(User::class, 'deallocate_by');
    }

    public function allocation()
    {
        return $this->belongsTo(MaintenanceAllocation::class, 'allocation_id');
    }
}
