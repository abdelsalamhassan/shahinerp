<?php

namespace Modules\Vms\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;
use DateTimeInterface;

class VehicleColor extends Model
{
    use SoftDeletes;
    protected $fillable = ['vehicle_color_ar', 'vehicle_color_en', 'vehicle_color_hex', 'added_by','updated_by'];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user(){
        return $this->belongsTo(User::class,'added_by');
    }

    public function vehicles(){
        return $this->hasMany(Vehicle::class);
    }
}

