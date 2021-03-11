<?php

namespace Modules\Maintenance\Entities;

use Modules\Management\Entities\Area;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;


class MaintenanceAreaForeman extends Model
{
    protected $guarded = [];
    protected $table = 'maintenance_area_foremen';

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }
}
