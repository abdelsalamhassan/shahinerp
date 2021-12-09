<?php

namespace Modules\Einvoice\Entities;

use App\City;
use App\Country;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class Address extends Model
{
    use SoftDeletes;
    protected $table = 'addresses';

    protected $fillable = [
        'addressable_id',
        'addressable_type',
        'country_id',
        'city_id',
        'district_name',
        'street_name',
        'building_number',
        'postal_code',
        'additional_no',
        'po_box_number',
        'other_ref_id',
        'created_by',
        'updated_by',
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

     public function addressable()
    {
        return $this->morphTo(__FUNCTION__, 'addressable_type', 'addressable_id');
    }

     /* public function companies()
    {

    return $this->morphTo();


    } */


}
