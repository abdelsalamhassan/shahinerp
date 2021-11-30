<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BusinessCustomer
 * 
 * @property int $id
 * @property int $customer_id
 * @property string $cr_number
 * @property string $vat_no
 * @property string|null $contact_person_name
 * @property string|null $contact_person_job
 * @property string|null $contact_person_phone
 * @property string|null $contact_person_email
 * 
 * @property Customer $customer
 *
 * @package App\Models
 */
class BusinessCustomer extends Model
{
	protected $table = 'business_customers';
	public $timestamps = false;

	protected $casts = [
		'customer_id' => 'int'
	];

	protected $fillable = [
		'customer_id',
		'cr_number',
		'vat_no',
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
