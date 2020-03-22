<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class MaintenanceRequest extends Model
{
//    protected $fillable = [];
    protected $guarded = [];

    protected function users()
    {
        return $this->belongsTo(User::class , 'added_by');
    }
    protected function machines()
    {
       return $this->belongsTo(MaintenanceMachine::class , 'maintenance_machine_id' );
    }
}
