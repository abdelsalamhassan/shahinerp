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
       return $this->hasMany(MaintenanceItem::class,'maintenance_item_id');
    }
}
