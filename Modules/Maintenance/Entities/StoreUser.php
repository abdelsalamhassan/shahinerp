<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Management\Entities\User;

class StoreUser extends Model
{
    protected $fillable = [];

    public function users()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function storages()
    {
        return $this->belongsTo(MaintenanceStorage::class,'maintenance_storage_id');
    }


}
