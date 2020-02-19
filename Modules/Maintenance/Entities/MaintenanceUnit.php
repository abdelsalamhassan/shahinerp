<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;

class MaintenanceUnit extends Model
{
    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(MaintenanceItem::class);
    }
}
