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

	public function customerType()
	{
		return $this->belongsTo(CustomerType::class);
	}

	public function businessCustomer()
	{
		return $this->hasOne(BusinessCustomer::class);
	}

	public function individualCustomer()
	{
		return $this->hasOne(IndividualCustomer::class);
	}

	public function invoices()
	{
		return $this->hasMany(Invoice::class);
	}

    public function address()
    {
        return $this->morphOne(Address::class,'addressable');
    }

    public function identifier()
    {
        return $this->morphOne(Identifier::class,'identifirable');
    }
}
