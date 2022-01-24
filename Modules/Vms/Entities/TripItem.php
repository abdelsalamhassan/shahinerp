<?php

namespace Modules\Vms\Entities;

use Modules\Vms\Entities\Trip;
use Modules\Vms\Entities\Routes;
use Illuminate\Database\Eloquent\Model;

class TripItem extends Model
{
    protected $fillable = [
        'trip_id',
        'start_location',
        'end_location',
        'total_distance',
        'cargo_weight',
        'project_id',
        'route_id',
        'trip_id',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
    public function location(){
        return $this->belongsTo(Location::class, 'start_location', 'end_location');
    }
    public function route(){
        return $this->belongsTo(Routes::class ,'route_id');
    }
    public function trip(){
        return $this->belongsTo(Trip::class ,'trip_id');
    }
}
