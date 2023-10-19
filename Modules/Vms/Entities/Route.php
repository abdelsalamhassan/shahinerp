<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Vms\Entities\Location;
use Modules\Vms\Entities\TripItem;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class Route extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'start_location',
        'end_location',
        'going_distance',
        'incoming_distance',
        'total_distance',
        'price_for_liter',
        'consumption_rate',
        'total_liter',
        'extra_cost',
        'rounding_value',
        'total_cost',
        'normal_trip_cost',
        'extra_trip_cost',
        'added_by',
        'updated_by',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function startLocation()
    {
        return $this->belongsTo(Location::class, 'start_location');
    }

    public function endLocation()
    {
        return $this->belongsTo(Location::class, 'end_location');
    }

    public function trips()
    {
        return $this->hasMany(Trip::class, 'route_id');
    }

    public function tripItems()
    {
        return $this->hasMany(TripItem::class, 'route_id');
    }
}
