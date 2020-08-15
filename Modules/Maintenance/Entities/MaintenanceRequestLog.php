<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;

class MaintenanceRequestLog extends Model
{
    protected $fillable = [];

    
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
}
