<?php

namespace Modules\Maintenance\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Country;

class MachineManufacturer extends Model
{
    use SoftDeletes;

    protected $fillable = [];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function machine()
    {
        return $this->belongsTo(MaintenanceMachine::class, 'manufacturer_id');
    }
}
