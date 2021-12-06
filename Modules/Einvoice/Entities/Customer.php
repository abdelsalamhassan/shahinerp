<?php

namespace Modules\Einvoice\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class Customer extends Model
{
	use SoftDeletes;
	protected $table = 'customers';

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


    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater(){
        return $this->belongsTo(User::class,'updated_by');
    }

	public function customer_type()
	{
		return $this->belongsTo(CustomerType::class);
	}

	public function business_customer()
	{
		return $this->hasOne(BusinessCustomer::class);
	}

	public function individual_customer()
	{
		return $this->hasOne(IndividualCustomer::class);
	}

	public function invoices()
	{
		return $this->hasMany(Invoice::class);
	}

    public function address()
    {
        return $this->morphOne('Modules\Einvoice\Entities\Address','addressable');
    }
}
