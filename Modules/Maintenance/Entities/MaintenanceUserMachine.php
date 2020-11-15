<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;


class MaintenanceUserMachine extends Model
{
    protected $guarded = [];
    protected $table = 'maintenance_user_machines';

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function machine()
    {
        return $this->belongsTo(MaintenanceMachine::class, 'maintenance_machine_id');
    }

   
}
