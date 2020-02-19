<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;

class MaintenanceStorage extends Model
{
    protected $guarded = [];

    public function machines()
    {
        return $this->hasMany(MaintenanceMachine::class);
    }
    public function shelves()
    {
        return $this->hasMany(MaintenanceShelve::class);
    }
}
