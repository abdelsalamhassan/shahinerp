<?php

namespace Modules\Einvoice\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class Service extends Model
{
	use SoftDeletes;
	protected $table = 'services';

	protected $fillable = [
		'company_id',
		'code',
		'name_ar',
		'name_en',
		'created_by',
		'updated_by'
	];

    // public function user()
    // {
    //     return $this->belongsTo(User::class, 'added_by');
    // }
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

//	public function invoiceItems()
//	{
//		return $this->hasMany(InvoiceItem::class);
//	}

    public function invoice(){
            return $this->morphToMany(Invoice::class, 'billables','invoice_items');
    }

	public function noticeItems()
	{
		return $this->hasMany(NoticeItem::class);
	}
}
