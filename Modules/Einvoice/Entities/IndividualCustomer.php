<?php

namespace Modules\Einvoice\Entities;

use Illuminate\Database\Eloquent\Model;

class IndividualCustomer extends Model
{
	protected $table = 'individual_customers';
	public $timestamps = false;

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
