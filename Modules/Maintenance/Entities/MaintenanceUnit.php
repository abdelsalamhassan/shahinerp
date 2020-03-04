<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;

class MaintenanceUnit extends Model
{
    //protected $fillable = ['unit_name_ar','unit_name_en'];
    protected $guarded = [];

    public function items()
    {
//        return $this->hasMany(MaintenanceItem::class,'maintenance_item_id');
        return $this->belongsTo(MaintenanceStorage::class,'maintenance_item_id');
    }
}
