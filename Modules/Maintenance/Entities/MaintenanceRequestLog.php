<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class MaintenanceRequestLog extends Model
{
    use SoftDeletes; 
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

    public function maintenanceRequest()
    {
        return $this->belongsTo(MaintenanceRequest::class , 'problem_id');
    }
}
