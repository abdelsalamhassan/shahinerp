<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class IndividualCustomer
 * 
 * @property int $id
 * @property int $customer_id
 * @property string|null $identification_number
 * @property string|null $job_title
 * @property string|null $work_place
 * 
 * @property Customer $customer
 *
 * @package App\Models
 */
class IndividualCustomer extends Model
{
	protected $table = 'individual_customers';
	public $timestamps = false;

	protected $casts = [
		'customer_id' => 'int'
	];

	protected $fillable = [
		'customer_id',
		'identification_number',
		'job_title',
		'work_place'
	];

	public function customer()
	{
		return $this->belongsTo(Customer::class);
	}
}
