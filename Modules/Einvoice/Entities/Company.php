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
		'group_vat_no',
		'phone_number',
		'fax_number',
		'email',
		'website',
		'logo',
		'full_logo',
		'watermark',
		'invoice_template',
		'invoice_serial_start',
		'notice_serial_start',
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

    public function invoicers(){
        return $this->belongsToMany(User::class,'company_invoicers','company_id','invoicer_id');
    }

    public function supervisors(){
        return $this->belongsToMany(User::class,'company_supervisors','company_id','supervisor_id');
    }

	public function customerTypes()
	{
		return $this->hasMany(CustomerType::class);
	}

	public function invoices()
	{
		return $this->hasMany(Invoice::class);
	}

	public function notices()
	{
		return $this->hasMany(Notice::class);
	}

	public function salesmen()
	{
		return $this->hasMany(Salesman::class);
	}

	public function services()
	{
		return $this->hasMany(Service::class);
	}

	public function products()
	{
		return $this->hasMany(Product::class);
	}

    public function address()
    {
        return $this->morphOne(Address::class,'addressable');
    }

    public function identifier()
    {
        return $this->morphOne(Identifier::class,'identifirable');
    }

    public function bankAccounts()
    {
        return $this->hasMany(BankAccount::class);
    }
}
