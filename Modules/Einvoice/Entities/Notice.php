<?php

namespace Modules\Einvoice\Entities;

use Modules\Management\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Einvoice\Entities\Currency;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notice extends Model
{
	use SoftDeletes;
	protected $table = 'notices';

	protected $dates = [
		'issue_date',
		'saved_at'
	];

	protected $fillable = [
		'invoice_id',
		'issue_date',
		'serial_number',
		'alpha_serial_number',
		'total_amount',
		'total_discount',
		'total_amount_no_vat',
		'amount_currency_id',
		'vat_percentage',
		'vat_amount',
		'vat_currency_id',
		'currency_rate',
		'total_amount_with_vat',
		'notes',
		'created_by',
		'saved_by',
		'updated_by',
		'saved_at'
	];

     public function amountCurrency()
    {
        return $this->belongsTo(Currency::class, 'amount_currency_id');
    }


	public function currency()
	{
		return $this->belongsTo(Currency::class, 'vat_currency_id');
	}


    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater(){
        return $this->belongsTo(User::class,'updated_by');
    }

	public function invoice()
	{
		return $this->belongsTo(Invoice::class);
	}

	public function noticeItems()
	{
		return $this->hasMany(NoticeItem::class);
	}
}
