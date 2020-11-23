<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\SoftDeletes;
 
class MaintenanceStorage extends Model
{
    use SoftDeletes ;
    protected $guarded = [];


    public function shelves()
    {
        return $this->hasMany(MaintenanceShelve::class, 'maintenance_storage_id');
    }

    public function entries()
    {
        return $this->hasMany(MaintenanceEntry::class,'storage_id');
    }

    public function storeUsers()
    {
        return $this->belongsToMany(User::class,'store_users');
    }

}
