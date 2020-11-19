<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class MaintenanceUnit extends Model
{
    use SoftDeletes ; 

    protected $guarded = [];

    public function items()
    {
       return $this->hasMany(MaintenanceItem::class);
    }

    public function itemPrimaryUnit()
    {
        return $this->hasMany(MaintenanceItem::class , 'item_primary_unit_id');
    }
    public function itemSecondaryUnit()
    {
        return $this->hasMany(MaintenanceItem::class , 'item_secondary_unit_id');
    }

}
