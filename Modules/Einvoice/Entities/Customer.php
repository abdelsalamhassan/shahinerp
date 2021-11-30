<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Customer
 * 
 * @property int $id
 * @property int $customer_type_id
 * @property string $code
 * @property string $name_ar
 * @property string $name_en
 * @property string $phone_number
 * @property string $email
 * @property bool $is_individual
 * @property int $created_by
 * @property int|null $updated_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property User|null $user
 * @property CustomerType $customer_type
 * @property Collection|BusinessCustomer[] $business_customers
 * @property Collection|IndividualCustomer[] $individual_customers
 * @property Collection|Invoice[] $invoices
 *
 * @package App\Models
 */
class Customer extends Model
{
	use SoftDeletes;
	protected $table = 'customers';

	protected $casts = [
		'customer_type_id' => 'int',
		'is_individual' => 'bool',
		'created_by' => 'int',
		'updated_by' => 'int'
	];

	protected $fillable = [
		'customer_type_id',
		'code',
		'name_ar',
		'name_en',
		'phone_number',
		'email',
		'is_individual',
		'created_by',
		'updated_by'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'updated_by');
	}

	public function customer_type()
	{
		return $this->belongsTo(CustomerType::class);
	}

	public function business_customers()
	{
		return $this->hasMany(BusinessCustomer::class);
	}

	public function individual_customers()
	{
		return $this->hasMany(IndividualCustomer::class);
	}

	public function invoices()
	{
		return $this->hasMany(Invoice::class);
	}
}
