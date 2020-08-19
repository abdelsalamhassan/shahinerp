<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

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
    public function items()
    {
        return $this->hasMany(MaintenanceItem::class);//need to sure
    }

    public function storeUsers()
    {
            return $this->belongsToMany(User::class,'store_users');
    }

}
