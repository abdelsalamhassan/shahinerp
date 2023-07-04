<?php

namespace Modules\Vms\Entities;

use App\City;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Vms\Entities\Trip;
use Modules\Vms\Entities\Routes;
use Modules\Vms\Entities\TripItem;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class Location extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'city_id',
        'location_name_ar',
        'location_name_en',
        'added_by',
        'updated_by'
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    /*public function trips()
    {
        return $this->hasMany(Trip::class, 'sart_location', 'end_location');
    }

    public function tripItems()
    {
        return $this->hasMany(TripItem::class, 'sart_location', 'end_location');
    }

    public function routes()
    {
        return $this->hasMany(Routes::class, 'sart_location', 'end_location');
    }*/
}
