<?php

namespace Modules\Einvoice\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class CustomerType extends Model
{
	use SoftDeletes;
	protected $table = 'customer_types';

	protected $fillable = [
		'company_id',
		'code',
		'name_ar',
		'name_en',
		'created_by',
		'updated_by'
	];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}

	
    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }
    
    public function updater(){
        return $this->belongsTo(User::class,'updated_by');
    }

	public function customers()
	{
		return $this->hasMany(Customer::class);
	}
}
