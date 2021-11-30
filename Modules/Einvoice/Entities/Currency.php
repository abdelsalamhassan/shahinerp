<?php

namespace Modules\Einvoice\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;

class Currency extends Model
{
	use SoftDeletes;
	protected $table = 'currencies';

	protected $fillable = [
		'code_ar',
		'code_en',
		'name_ar',
		'name_en',
		'is_default',
		'created_by',
		'updated_by'
	];

	
    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }
    
    public function updater(){
        return $this->belongsTo(User::class,'updated_by');
    }

	public function invoice_items()
	{
		return $this->hasMany(InvoiceItem::class, 'vat_currency_id');
	}

	public function invoices()
	{
		return $this->hasMany(Invoice::class, 'vat_currency_id');
	}

	public function notice_items()
	{
		return $this->hasMany(NoticeItem::class, 'vat_currency_id');
	}

	public function notices()
	{
		return $this->hasMany(Notice::class, 'vat_currency_id');
	}
}
