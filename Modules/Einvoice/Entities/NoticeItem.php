<?php

namespace Modules\Einvoice\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\Entities\User;


class NoticeItem extends Model
{
	use SoftDeletes;
	protected $table = 'notice_items';

	protected $fillable = [
		'notice_id',
        'billable_id',
        'billable_type',
        'service_description',
		'quantity',
		'unit_price',
		'total_amount',
		'total_discount',
		'discount_percentage',
		'total_amount_no_vat',
		'amount_currency_id',
		'vat_percentage',
		'vat_amount',
		'vat_currency_id',
		'currency_rate',
		'total_amount_with_vat',
		'tax_code',
		'created_by',
		'updated_by'
	];

    public function amountCurrency()
    {
        return $this->belongsTo(Currency::class, 'amount_currency_id');
    }

    public function vatCurrency()
    {
        return $this->belongsTo(Currency::class, 'vat_currency_id');
    }

    public function creator(){
        return $this->belongsTo(User::class,'created_by');
    }

    public function updater(){
        return $this->belongsTo(User::class,'updated_by');
    }

	public function notice()
	{
		return $this->belongsTo(Notice::class);
	}

    public function billable()
    {
        return $this->morphTo();
    }
}
