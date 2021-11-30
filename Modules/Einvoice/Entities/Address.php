<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Address
 * 
 * @property int $id
 * @property int $addressable_id
 * @property string $addressable_type
 * @property int $country_id
 * @property int $city_id
 * @property string $district_name
 * @property string $street_name
 * @property string $building_number
 * @property string $postal_code
 * @property string $po_box_number
 * @property string $other_ref_id
 * @property int $created_by
 * @property int|null $updated_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property City $city
 * @property Country $country
 * @property User|null $user
 *
 * @package App\Models
 */
class Address extends Model
{
	use SoftDeletes;
	protected $table = 'addresses';

	protected $casts = [
		'addressable_id' => 'int',
		'country_id' => 'int',
		'city_id' => 'int',
		'created_by' => 'int',
		'updated_by' => 'int'
	];

	protected $fillable = [
		'addressable_id',
		'addressable_type',
		'country_id',
		'city_id',
		'district_name',
		'street_name',
		'building_number',
		'postal_code',
		'po_box_number',
		'other_ref_id',
		'created_by',
		'updated_by'
	];

	public function city()
	{
		return $this->belongsTo(City::class);
	}

	public function country()
	{
		return $this->belongsTo(Country::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'updated_by');
	}
}
