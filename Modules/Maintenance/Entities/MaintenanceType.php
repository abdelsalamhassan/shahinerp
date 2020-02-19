<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;

class MaintenanceType extends Model
{
    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(MaintenanceType::class);
    }
}
