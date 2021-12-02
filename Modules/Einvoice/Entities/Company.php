<?php

namespace Modules\Einvoice\Entities;

use Modules\Management\Entities\User;
use Modules\Einvoice\Entities\Address;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
	use SoftDeletes;
	protected $table = 'companies';

	protected $fillable = [
		'code',
		'name_ar',
		'name_en',
		'cr_number',
		'vat_no',
		'phone_number',
		'fax_number',
		'email',
		'website',
		'logo',
		'full_logo',
		'watermark',
		'invoice_template',
		'invoice_serial_start',
		'invoice_user',
		'created_by',
		'updated_by'
	];


    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater(){
        return $this->belongsTo(User::class,'updated_by');
    }

    public function invoicer(){
        return $this->belongsTo(User::class,'invoice_user');
    }

	public function customer_types()
	{
		return $this->hasMany(CustomerType::class);
	}

	public function invoices()
	{
		return $this->hasMany(Invoice::class);
	}

	public function salesmen()
	{
		return $this->hasMany(Salesman::class);
	}

	public function services()
	{
		return $this->hasMany(Service::class);
	}

     public function addresses()
    {
        return $this->morphMany('Modules\Einvoice\Entities\Address','addressable');
    }


}
