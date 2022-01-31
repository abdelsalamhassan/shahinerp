<?php

/**
 * Created by Reliese Model.
 */

namespace App;

use Modules\Vms\Entities\Location;
use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class City extends Model
{
	use SoftDeletes;
	protected $table = 'cities';

	protected $fillable = [
		'country_id',
		'city_name_ar',
		'city_name_en',
		'created_by',
		'updated_by'
	];

	public function country()
	{
		return $this->belongsTo(Country::class);
	}

    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater(){
        return $this->belongsTo(User::class,'updated_by');
    }

	public function addresses()
	{
		return $this->hasMany(Address::class);
	}
	public function locations(){
		return $this->hasMany(Location::class,'city_id');
	}
}
