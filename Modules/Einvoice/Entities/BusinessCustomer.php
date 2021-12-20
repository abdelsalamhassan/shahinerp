<?php

namespace Modules\Einvoice\Entities;

use Illuminate\Database\Eloquent\Model;

class BusinessCustomer extends Model
{
	protected $table = 'business_customers';
	public $timestamps = false;

	protected $fillable = [
		'customer_id',
		'cr_number',
		'vat_no',
		'group_vat_no',
		'contact_person_name',
		'contact_person_job',
		'contact_person_phone',
		'contact_person_email'
	];

	public function customer()
	{
		return $this->belongsTo(Customer::class);
	}
}
